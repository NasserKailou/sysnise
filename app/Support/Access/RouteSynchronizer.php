<?php

namespace App\Support\Access;

use App\Models\Permission;
use App\Models\RoutePermission;
use Illuminate\Routing\Route as LaravelRoute;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Parcourt les routes protégées par le middleware « route.permission » et
 * crée, pour chaque route encore inconnue :
 *   - la fonctionnalité (permission) proposée par RoutePermissionResolver,
 *   - la ligne de correspondance route -> fonctionnalité.
 *
 * Ne modifie JAMAIS une correspondance existante (les choix faits dans
 * l'interface sont conservés).
 */
class RouteSynchronizer
{
    public function __construct(
        private RoutePermissionResolver $resolver,
        private AccessManager $access,
    ) {
    }

    /**
     * Routes protégées actuellement déclarées : clé => [nom, uri, méthode].
     *
     * @return array<string,array{name:?string,uri:string,method:string}>
     */
    public function currentRoutes(): array
    {
        $middleware = config('access.route_middleware', 'route.permission');
        $found = [];

        /** @var LaravelRoute $route */
        foreach (Route::getRoutes()->getRoutes() as $route) {
            if (! in_array($middleware, $route->gatherMiddleware(), true)) {
                continue;
            }

            $methods = array_values(array_diff($route->methods(), ['HEAD']));
            $method = $methods[0] ?? 'GET';
            $key = $this->resolver->keyFor($route->getName(), $route->uri(), $method);

            $found[$key] ??= ['name' => $route->getName(), 'uri' => $route->uri(), 'method' => $method];
        }

        return $found;
    }

    /**
     * @return array{routes:int,new_routes:int,new_permissions:int,orphans:int,pruned:int}
     */
    public function sync(bool $prune = false): array
    {
        $routes = $this->currentRoutes();
        $stats = ['routes' => count($routes), 'new_routes' => 0, 'new_permissions' => 0, 'orphans' => 0, 'pruned' => 0];

        DB::transaction(function () use ($routes, $prune, &$stats) {
            $existing = RoutePermission::query()->pluck('route_key')->flip();
            $publicPatterns = (array) config('access.public_routes', []);

            foreach ($routes as $key => $info) {
                if ($existing->has($key)) {
                    continue;
                }

                $permissionId = null;
                $isPublic = $info['name'] && $publicPatterns && Str::is($publicPatterns, $info['name']);

                if (! $isPublic) {
                    $s = $this->resolver->suggest($info['name'], $info['uri'], $info['method']);

                    $permission = Permission::query()->firstOrCreate(
                        ['name' => $s['name']],
                        ['label' => $s['label'], 'module' => $s['module'], 'is_auto' => true, 'is_system' => false]
                    );

                    if ($permission->wasRecentlyCreated) {
                        $stats['new_permissions']++;
                    }

                    $permissionId = $permission->id;
                }

                RoutePermission::query()->create(['route_key' => $key, 'permission_id' => $permissionId]);
                $stats['new_routes']++;
            }

            $orphans = RoutePermission::query()->whereNotIn('route_key', array_keys($routes) ?: [''])->get();
            $stats['orphans'] = $orphans->count();

            if ($prune && $orphans->isNotEmpty()) {
                $stats['pruned'] = RoutePermission::query()
                    ->whereIn('id', $orphans->pluck('id'))
                    ->delete();
                $stats['orphans'] -= $stats['pruned'];
            }
        });

        $this->access->flush();

        return $stats;
    }
}
