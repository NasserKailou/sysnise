<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Authentification de l'API par jeton « Authorization: Bearer ... ». */
class AuthentifierApi
{
    public function handle(Request $request, Closure $next): Response
    {
        $jeton = ApiToken::trouver($request->bearerToken());
        $utilisateur = $jeton?->user; // un compte supprimé n'est plus retrouvé

        if ($utilisateur === null) {
            return response()->json(['message' => 'Authentification requise.'], 401);
        }

        $jeton->update(['dernier_usage' => now()]);
        Auth::setUser($utilisateur);
        $request->setUserResolver(fn () => $utilisateur);
        $request->attributes->set('jeton_api', $jeton);

        return $next($request);
    }
}
