<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Usage : ->middleware("role:admin")  ou  ->middleware("role:admin|editeur")
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        $names = collect($roles)->flatMap(fn ($r) => explode("|", $r))->filter()->all();

        if (! $user || ! ($user->isSuperAdmin() || $user->hasRole($names))) {
            abort(403, "Accès refusé.");
        }

        return $next($request);
    }
}
