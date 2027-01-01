<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\SynchronisationService;
use App\Support\Access\AccessManager;
use App\Support\VisiteurPublic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

/** Synchronisation incrémentale des données consultées hors ligne. */
class SynchronisationController extends Controller
{
    /** Étape 1 : une empreinte par collection. Le mobile ne demande que celles qui diffèrent. */
    public function etat(Request $request, AccessManager $acces): JsonResponse
    {
        $service = new SynchronisationService($request->user(), $acces);
        $etat = [];
        foreach (array_keys(SynchronisationService::COLLECTIONS) as $nom) {
            if ($this->anonyme($request)) {
                // Un seul calcul partagé par tous les visiteurs, au plus toutes les 2 minutes.
                $lignes = Cache::remember($this->cle($request, $nom), 120, fn () => $service->collection($nom));
            } else {
                $lignes = $service->collection($nom);
                Cache::put($this->cle($request, $nom), $lignes, now()->addMinutes(5));
            }
            $etat[$nom] = ['empreinte' => SynchronisationService::empreinte($lignes), 'nombre' => count($lignes)];
        }

        return $this->compresser($request, ['collections' => $etat, 'date' => now()->toIso8601String()]);
    }

    /** Étape 2 : lignes nouvelles ou modifiées d'une collection, et identifiants disparus. */
    public function lignes(Request $request, AccessManager $acces): JsonResponse
    {
        $donnees = $request->validate([
            'collection' => ['required', Rule::in(array_keys(SynchronisationService::COLLECTIONS))],
            'connues' => ['present', 'array'],
            'connues.*' => ['string', 'max:32'],
        ]);
        $nom = $donnees['collection'];
        $service = new SynchronisationService($request->user(), $acces);
        // Même instantané que l'étape 1 ; le droit est revérifié à chaque appel.
        $lignes = $service->autorisee($nom)
            ? (Cache::get($this->cle($request, $nom)) ?? $service->collection($nom))
            : [];

        $modifiees = [];
        foreach ($lignes as $id => $ligne) {
            if (($donnees['connues'][$id] ?? null) !== $ligne['hash']) {
                $modifiees[] = ['id' => (string) $id, 'hash' => $ligne['hash'], 'data' => $ligne['data']];
            }
        }
        $supprimees = [];
        foreach (array_keys($donnees['connues']) as $id) {
            if (! isset($lignes[$id])) {
                $supprimees[] = (string) $id;
            }
        }

        return $this->compresser($request, [
            'empreinte' => SynchronisationService::empreinte($lignes),
            'modifiees' => $modifiees,
            'supprimees' => $supprimees,
        ]);
    }

    private function anonyme(Request $request): bool
    {
        return $request->user() instanceof VisiteurPublic;
    }

    private function cle(Request $request, string $collection): string
    {
        $qui = $this->anonyme($request) ? 'public' : $request->attributes->get('jeton_api')->getKey();

        return 'sync:' . $qui . ':' . $collection;
    }

    private function compresser(Request $request, array $contenu): JsonResponse
    {
        $reponse = response()->json($contenu, 200, [], JSON_UNESCAPED_UNICODE);
        $corps = $reponse->getContent();
        if (strlen($corps) > 1024 && function_exists('gzencode') && ! ini_get('zlib.output_compression')
            && str_contains((string) $request->header('Accept-Encoding'), 'gzip')) {
            $reponse->setContent(gzencode($corps, 6));
            $reponse->headers->set('Content-Encoding', 'gzip');
            $reponse->headers->set('Vary', 'Accept-Encoding');
        }

        return $reponse;
    }
}
