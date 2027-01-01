<?php

namespace App\Http\Middleware;

use App\Support\Access\AccessManager;
use App\Support\Access\RoutePermissionResolver;
use Closure;
use Illuminate\Http\Request;

/**
 * Contrôle DYNAMIQUE : la fonctionnalité exigée par la route est lue dans la
 * table route_permissions (modifiable depuis Administration > Routes).
 *
 * À placer APRÈS le middleware « auth ».
 */
class CheckRoutePermission
{
    public function __construct(
        private AccessManager $access,
        private RoutePermissionResolver $resolver,
    ) {
    }

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            abort(403, "Authentification requise.");
        }

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $route = $request->route();

        // Visiteur anonyme : lecture seule (ces routes passent par « api.lecture »).
        if ($user instanceof \App\Support\VisiteurPublic) {
            abort_unless($request->isMethod('GET'), 403, 'Un compte est nécessaire.');

            return $next($request);
        }
        $methods = array_values(array_diff($route->methods(), ["HEAD"]));
        $key = $this->resolver->keyFor($route->getName(), $route->uri(), $methods[0] ?? "GET");
        $map = $this->access->routeMap();

        if (! array_key_exists($key, $map)) {
            if (config("access.unmapped_routes", "deny") === "allow") {
                return $next($request);
            }
            abort(403, "Cette page n’est pas encore référencée dans les autorisations. Contactez l’administrateur.");
        }

        $required = $map[$key];

        // NULL = route libre (tout utilisateur connecté)
        if ($required === null || $user->hasPermission($required)) {
            return $next($request);
        }

        abort(403, "Vous n’avez pas l’autorisation d’accéder à cette fonctionnalité ({$required}).");
    }
}
