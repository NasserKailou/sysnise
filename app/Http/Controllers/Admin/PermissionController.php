<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    private const NAME_RULE = 'regex:/^[A-Za-z0-9_.\-]+$/';

    public function index(Request $request)
    {
        $query = Permission::query()->withCount(['roles', 'routes'])->orderBy('module')->orderBy('name');

        if ($q = trim((string) $request->input('q', ''))) {
            $like = '%' . mb_strtolower($q) . '%';
            $query->where(fn ($w) => $w
                ->whereRaw('LOWER(name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(label) LIKE ?', [$like]));
        }

        if ($group = $request->input('group')) {
            $query->where(fn ($w) => $w->where('module', $group)->orWhere('module', 'like', $group . '.%'));
        }

        match ($request->input('source')) {
            'auto'   => $query->where('is_auto', true),
            'manual' => $query->where('is_auto', false),
            'unused' => $query->doesntHave('routes')->where('is_system', false),
            default  => null,
        };

        $groups = Permission::query()->whereNotNull('module')->distinct()->pluck('module')
            ->map(fn ($m) => explode('.', $m)[0])->unique()->sort()->values();

        return view('admin.permissions.index', [
            'permissions' => $query->paginate(30)->withQueryString(),
            'groups'      => $groups,
            'filters'     => ['q' => $q, 'group' => $group, 'source' => $request->input('source')],
        ]);
    }

    public function create()
    {
        return view('admin.permissions.create', ['permission' => new Permission()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255', self::NAME_RULE, \App\Support\Regle::unique('permissions', 'name')],
            'label'       => ['nullable', 'string', 'max:255'],
            'module'      => ['nullable', 'string', 'max:191', self::NAME_RULE],
            'description' => ['nullable', 'string'],
        ]);

        Permission::create([
            'name'        => $data['name'],
            'label'       => $data['label'] ?? $data['name'],
            'module'      => $data['module'] ?? $this->guessModule($data['name']),
            'description' => $data['description'] ?? null,
            'is_auto'     => false,
        ]);

        return redirect()->route('admin.permissions.index')->with('success', 'Fonctionnalité créée. Pensez à l’attribuer à un rôle.');
    }

    public function edit(Permission $permission)
    {
        return view('admin.permissions.edit', [
            'permission' => $permission,
            'routes'     => $permission->routes()->orderBy('route_key')->pluck('route_key'),
            'roles'      => $permission->roles()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Permission $permission)
    {
        $data = $request->validate([
            'name'        => $permission->is_system
                ? ['nullable']
                : ['required', 'string', 'max:255', self::NAME_RULE, \App\Support\Regle::unique('permissions', 'name', $permission->id)],
            'label'       => ['nullable', 'string', 'max:255'],
            'module'      => ['nullable', 'string', 'max:191', self::NAME_RULE],
            'description' => ['nullable', 'string'],
        ]);

        $attributes = [
            'label'       => $data['label'] ?? $permission->name,
            'module'      => $data['module'] ?? null,
            'description' => $data['description'] ?? null,
        ];
        if (! $permission->is_system) {
            $attributes['name'] = $data['name'];
        }
        $permission->update($attributes);

        return redirect()->route('admin.permissions.index')->with('success', 'Fonctionnalité mise à jour.');
    }

    public function destroy(Permission $permission)
    {
        if ($permission->is_system) {
            return back()->with('error', 'Cette fonctionnalité système ne peut pas être supprimée.');
        }

        $routes = $permission->routes()->count();
        $permission->delete();

        return back()->with('success', 'Fonctionnalité supprimée.' . ($routes
            ? " {$routes} route(s) qui l'utilisaient ne sont plus référencées : réaffectez-les (Administration > Routes) ou relancez la synchronisation."
            : ''));
    }

    private function guessModule(string $name): ?string
    {
        return str_contains($name, '.') ? substr($name, 0, strrpos($name, '.')) : null;
    }
}
