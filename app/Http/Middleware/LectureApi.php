<?php

namespace App\Http\Middleware;

use App\Support\VisiteurPublic;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lecture de l'API. Avec un jeton : mêmes contrôles que « auth.api ».
 * Sans jeton : visiteur anonyme, si la consultation publique est activée.
 */
class LectureApi
{
    public function __construct(private AuthentifierApi $authentification)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->bearerToken() !== null || ! config('sysnise.api_lecture_publique')) {
            return $this->authentification->handle($request, $next);
        }

        $visiteur = new VisiteurPublic();
        Auth::setUser($visiteur);
        $request->setUserResolver(fn () => $visiteur);

        return $next($request);
    }
}
