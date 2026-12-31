<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\Access\PermissionTree;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->with('roles')->orderBy('name');

        $status = $request->input('status', 'active');
        if ($status === 'deleted') {
            $query->onlyTrashed();
        } elseif ($status === 'all') {
            $query->withTrashed();
        }

        if ($q = trim((string) $request->input('q', ''))) {
            $like = '%' . mb_strtolower($q) . '%';
            $query->where(fn ($w) => $w
                ->whereRaw('LOWER(name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(email) LIKE ?', [$like]));
        }

        if ($roleId = $request->input('role')) {
            $query->whereHas('roles', fn ($r) => $r->where('roles.id', $roleId));
        }

        return view('admin.users.index', [
            'users'  => $query->paginate(15)->withQueryString(),
            'roles'  => Role::orderBy('name')->get(),
            'filters' => ['q' => $q, 'role' => $roleId, 'status' => $status],
        ]);
    }

    public function create()
    {
        return view('admin.users.create', [
            'user'         => new User(),
            'roles'        => $this->assignableRoles(),
            'userRoleIds'  => old('roles', []),
            'institutions' => $this->institutions(),
        ]);
    }

    public function store(Request $request)
    {
        $institutions = $this->institutions();
        $data = $request->validate($this->rules(null, $institutions !== null));
        $roleIds = $this->allowedRoleIds($request);

        DB::transaction(function () use ($data, $roleIds, $institutions) {
            $user = new User();
            $attributes = [
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ];
            if ($institutions !== null) {
                $attributes['institution_tutelle_id'] = $data['institution_tutelle_id'] ?? null;
            }
            $user->forceFill($attributes)->save();
            $user->syncRoles($roleIds);
        });

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user)
    {
        $this->authorizeTarget($user);

        return view('admin.users.edit', [
            'user'         => $user,
            'roles'        => $this->assignableRoles($user),
            'userRoleIds'  => old('roles', $user->roles->pluck('id')->all()),
            'institutions' => $this->institutions(),
            'isSuper'      => $user->isSuperAdmin(),
            'effective'    => $user->isSuperAdmin() ? [] : PermissionTree::build($user->getAllPermissions()),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeTarget($user);

        $institutions = $this->institutions();
        $data = $request->validate($this->rules($user, $institutions !== null));
        $roleIds = $this->allowedRoleIds($request, $user);

        $superId = $this->superRoleId();
        if ($superId && $this->isLastSuperAdmin($user) && ! in_array($superId, $roleIds, true)) {
            return back()->withInput()->with('error', 'Impossible de retirer le rôle « ' . config('access.super_admin_role') . ' » au dernier super administrateur.');
        }

        DB::transaction(function () use ($user, $data, $roleIds, $institutions) {
            $attributes = ['name' => $data['name'], 'email' => $data['email']];
            if (! empty($data['password'])) {
                $attributes['password'] = Hash::make($data['password']);
            }
            if ($institutions !== null) {
                $attributes['institution_tutelle_id'] = $data['institution_tutelle_id'] ?? null;
            }
            $user->forceFill($attributes)->save();
            $user->syncRoles($roleIds);
        });

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour.');
    }

    /** Suppression logique (colonne deleted_on) : l'utilisateur ne peut plus se connecter. */
    public function destroy(User $user)
    {
        $this->authorizeTarget($user);

        if ($user->is(Auth::user())) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }
        if ($this->isLastSuperAdmin($user)) {
            return back()->with('error', 'Impossible de désactiver le dernier super administrateur.');
        }

        $user->delete();

        return back()->with('success', 'Utilisateur désactivé. Il peut être restauré depuis le filtre « Désactivés ».');
    }

    public function restore(int $id)
    {
        User::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Utilisateur restauré.');
    }

    // ------------------------------------------------------------------

    private function rules(?User $user, bool $withInstitution): array
    {
        $rules = [
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password'  => $user
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
            'roles'     => ['nullable', 'array'],
            'roles.*'   => ['integer', \App\Support\Regle::existe('roles')],
        ];

        if ($withInstitution) {
            $rules['institution_tutelle_id'] = ['nullable', 'integer', \App\Support\Regle::existe('institution_tutelles')];
        }

        return $rules;
    }

    private function superRoleId(): ?int
    {
        return Role::where('name', config('access.super_admin_role'))->value('id');
    }

    /** Rôles proposés dans le formulaire : seul un super admin peut attribuer le rôle super admin. */
    private function assignableRoles(?User $target = null)
    {
        $roles = Role::orderBy('name')->get();

        if (! Auth::user()->isSuperAdmin()) {
            $roles = $roles->reject(fn (Role $r) => $r->isSuperAdmin())->values();
        }

        return $roles;
    }

    /** @return int[] */
    private function allowedRoleIds(Request $request, ?User $target = null): array
    {
        $ids = collect($request->input('roles', []))->map(fn ($id) => (int) $id);

        if (! Auth::user()->isSuperAdmin() && ($superId = $this->superRoleId())) {
            $ids = $ids->reject(fn ($id) => $id === (int) $superId);
        }

        return $ids->unique()->values()->all();
    }

    private function authorizeTarget(User $user): void
    {
        abort_if(
            $user->isSuperAdmin() && ! Auth::user()->isSuperAdmin(),
            403,
            'Seul un super administrateur peut modifier un super administrateur.'
        );
    }

    private function isLastSuperAdmin(User $user): bool
    {
        $superId = $this->superRoleId();
        if (! $superId || ! $user->roles()->where('roles.id', $superId)->exists()) {
            return false;
        }

        return User::query()
            ->where('users.id', '!=', $user->id)
            ->whereHas('roles', fn ($q) => $q->where('roles.id', $superId))
            ->doesntExist();
    }

    /** Liste [id => libellé] des institutions de tutelle, ou null si la table/colonne n'existe pas. */
    private function institutions(): ?array
    {
        if (! Schema::hasTable('institution_tutelles') || ! Schema::hasColumn('users', 'institution_tutelle_id')) {
            return null;
        }

        $columns = Schema::getColumnListing('institution_tutelles');
        $label = collect(['nom', 'libelle', 'name', 'intitule', 'designation', 'sigle'])
            ->first(fn ($c) => in_array($c, $columns, true)) ?? 'id';

        return DB::table('institution_tutelles')->whereNull('deleted_on')->orderBy($label)->pluck($label, 'id')->all();
    }
}
