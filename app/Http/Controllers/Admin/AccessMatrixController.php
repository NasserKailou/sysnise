<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Support\Access\AccessManager;
use App\Support\Access\PermissionTree;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Vue d'ensemble « rôles x fonctionnalités » : toutes les cases sur une page,
 * comme l'onglet Permissions de Joomla.
 */
class AccessMatrixController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('name')->get();

        $assigned = DB::table('permission_role')->whereNull('deleted_on')->get()
            ->groupBy('role_id')
            ->map(fn ($rows) => array_flip($rows->pluck('permission_id')->all()))
            ->all();

        return view('admin.access.matrix', [
            'roles'    => $roles,
            'tree'     => PermissionTree::build(Permission::orderBy('module')->orderBy('name')->get()),
            'assigned' => $assigned,
        ]);
    }

    public function update(Request $request, AccessManager $access)
    {
        $request->validate([
            'roles'     => ['required', 'array'],
            'roles.*'   => ['integer', \App\Support\Regle::existe('roles')],
            'matrix'    => ['nullable', 'array'],
            'matrix.*'  => ['array'],
            'matrix.*.*' => ['integer'],
        ]);

        $validPermissionIds = Permission::query()->pluck('id')->flip();
        $matrix = $request->input('matrix', []);

        DB::transaction(function () use ($request, $matrix, $validPermissionIds) {
            foreach (Role::whereIn('id', $request->input('roles'))->get() as $role) {
                if ($role->isSuperAdmin()) {
                    continue; // toujours tous les droits
                }

                $ids = collect($matrix[$role->id] ?? [])
                    ->map(fn ($id) => (int) $id)
                    ->filter(fn ($id) => $validPermissionIds->has($id))
                    ->unique()
                    ->values()
                    ->all();

                $role->permissions()->sync($ids);
            }
        });

        $access->flush();

        return back()->with('success', 'Matrice des autorisations enregistrée.');
    }
}
