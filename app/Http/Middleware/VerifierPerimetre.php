<?php

namespace App\Http\Middleware;

use App\Models\CadreDeveloppement;
use App\Models\Projet;
use App\Support\Perimetre;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Refuse l'accès à un projet ou à un cadre hors du périmètre du compte.
 * S'applique à toute route dont un paramètre est un projet ou un cadre.
 */
class VerifierPerimetre
{
    public function handle(Request $request, Closure $next): Response
    {
        $utilisateur = $request->user();

        if ($utilisateur !== null) {
            $perimetre = Perimetre::pour($utilisateur);

            foreach ($request->route()->parameters() as $parametre) {
                if ($parametre instanceof Projet) {
                    abort_unless($perimetre->accede($parametre), 403, 'Ce projet est hors de votre périmètre.');
                }
                if ($parametre instanceof CadreDeveloppement) {
                    abort_unless($perimetre->accedeAuCadre($parametre), 403, 'Ce cadre est hors de votre périmètre.');
                }
            }
        }

        return $next($request);
    }
}
