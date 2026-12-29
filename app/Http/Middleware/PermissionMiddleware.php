<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Usage : ->middleware("permission:administration")
 *         ->middleware("permission:projets.create|projets.update")  (l’une OU l’autre)
 */
class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string ...$permissions)
    {
        $user = $request->user();
        $names = collect($permissions)->flatMap(fn ($p) => explode("|", $p))->filter()->all();

        if (! $user || ! $user->hasAnyPermission($names)) {
            abort(403, "Accès refusé.");
        }

        return $next($request);
    }
}
