<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Support\Access\AccessManager;
use App\Support\Access\PermissionTree;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])->orderBy('name')->get();

        return view('admin.roles.index', [
            'roles'            => $roles,
            'totalPermissions' => Permission::count(),
        ]);
    }

    public function create()
    {
        return view('admin.roles.create', [
            'role'     => new Role(),
            'tree'     => $this->tree(),
            'selected' => old('permissions', []),
            'readonly' => false,
        ]);
    }

    public function store(Request $request, AccessManager $access)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255', 'alpha_dash', \App\Support\Regle::unique('roles', 'name')],
            'label'         => ['nullable', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['integer', \App\Support\Regle::existe('permissions')],
        ]);

        $role = Role::create([
            'name'        => $data['name'],
            'label'       => $data['label'] ?? null,
            'description' => $data['description'] ?? null,
        ]);
        $role->permissions()->sync($data['permissions'] ?? []);
        $access->flush();

        return redirect()->route('admin.roles.index')->with('success', 'Rôle créé avec succès.');
    }

    public function edit(Role $role)
    {
        return view('admin.roles.edit', [
            'role'     => $role,
            'tree'     => $this->tree(),
            'selected' => old('permissions', $role->permissions()->pluck('permissions.id')->all()),
            'readonly' => $role->isSuperAdmin(),
        ]);
    }

    public function update(Request $request, Role $role, AccessManager $access)
    {
        $locked = $role->is_system || $role->isSuperAdmin();

        $data = $request->validate([
            'name'          => $locked ? ['nullable'] : ['required', 'string', 'max:255', 'alpha_dash', \App\Support\Regle::unique('roles', 'name', $role->id)],
            'label'         => ['nullable', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['integer', \App\Support\Regle::existe('permissions')],
        ]);

        $attributes = [
            'label'       => $data['label'] ?? null,
            'description' => $data['description'] ?? null,
        ];
        if (! $locked) {
            $attributes['name'] = $data['name'];
        }
        $role->update($attributes);

        // Le super administrateur a toujours tous les droits : rien à synchroniser.
        if (! $role->isSuperAdmin()) {
            $role->permissions()->sync($data['permissions'] ?? []);
        }
        $access->flush();

        return redirect()->route('admin.roles.index')->with('success', 'Rôle mis à jour avec succès.');
    }

    public function destroy(Role $role)
    {
        if ($role->is_system || $role->isSuperAdmin()) {
            return back()->with('error', 'Ce rôle système ne peut pas être supprimé.');
        }

        $count = $role->users()->count();
        $role->delete();

        return back()->with('success', 'Rôle supprimé' . ($count ? " ({$count} utilisateur(s) n'ont plus ce rôle)." : '.'));
    }

    private function tree(): array
    {
        return PermissionTree::build(Permission::orderBy('module')->orderBy('name')->get());
    }
}
