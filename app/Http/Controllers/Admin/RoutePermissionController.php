<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\RoutePermission;
use App\Support\Access\AccessManager;
use App\Support\Access\RouteSynchronizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Définit quelle fonctionnalité est exigée par chaque route de l'application.
 */
class RoutePermissionController extends Controller
{
    public const FREE = '(libre)';

    public function index(Request $request, RouteSynchronizer $synchronizer)
    {
        $current = $synchronizer->currentRoutes();

        $query = RoutePermission::query()->with('permission')->orderBy('route_key');

        if ($q = trim((string) $request->input('q', ''))) {
            $like = '%' . mb_strtolower($q) . '%';
            $query->where(fn ($w) => $w
                ->whereRaw('LOWER(route_key) LIKE ?', [$like])
                ->orWhereHas('permission', fn ($p) => $p->whereRaw('LOWER(name) LIKE ?', [$like])));
        }

        match ($request->input('filter')) {
            'free'   => $query->whereNull('permission_id'),
            'orphan' => $query->whereNotIn('route_key', array_keys($current) ?: ['']),
            default  => null,
        };

        $mappedKeys = RoutePermission::query()->pluck('route_key')->flip();

        return view('admin.access.routes', [
            'rows'        => $query->paginate(50)->withQueryString(),
            'permissions' => Permission::orderBy('name')->get(['id', 'name', 'label']),
            'current'     => $current,
            'pending'     => collect($current)->reject(fn ($_, $key) => $mappedKeys->has($key))->keys()->all(),
            'filters'     => ['q' => $q, 'filter' => $request->input('filter')],
            'free'        => self::FREE,
        ]);
    }

    public function update(Request $request, AccessManager $access)
    {
        $request->validate([
            'map'   => ['required', 'array'],
            'map.*' => ['nullable', 'string', 'max:255'],
        ]);

        $byName = Permission::query()->pluck('id', 'name');
        $changes = [];
        $errors = [];

        foreach ($request->input('map') as $rowId => $value) {
            $value = trim((string) $value);

            if ($value === self::FREE) {
                $changes[(int) $rowId] = null;
            } elseif ($byName->has($value)) {
                $changes[(int) $rowId] = $byName[$value];
            } else {
                $errors[] = $value === '' ? 'Une valeur vide a été ignorée (utilisez « ' . self::FREE . ' » pour une route libre).' : "Fonctionnalité inconnue : « {$value} ».";
            }
        }

        if ($errors) {
            return back()->withInput()->with('error', implode(' ', array_unique($errors)) . ' Aucune modification enregistrée.');
        }

        DB::transaction(function () use ($changes) {
            foreach ($changes as $rowId => $permissionId) {
                RoutePermission::query()->whereKey($rowId)->update(['permission_id' => $permissionId, 'updated_at' => now()]);
            }
        });

        $access->flush();

        return back()->with('success', 'Correspondances enregistrées.');
    }

    public function sync(Request $request, RouteSynchronizer $synchronizer)
    {
        $stats = $synchronizer->sync($request->boolean('prune'));

        $message = "Synchronisation terminée : {$stats['new_routes']} nouvelle(s) route(s) référencée(s), "
            . "{$stats['new_permissions']} nouvelle(s) fonctionnalité(s).";

        if ($stats['pruned']) {
            $message .= " {$stats['pruned']} correspondance(s) obsolète(s) supprimée(s).";
        } elseif ($stats['orphans']) {
            $message .= " {$stats['orphans']} correspondance(s) ne correspondent plus à aucune route (filtre « Obsolètes »).";
        }

        return back()->with('success', $message);
    }
}
