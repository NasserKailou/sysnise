<?php

namespace App\Http\Controllers\Api\V1;

use App\Support\VisiteurPublic;
use App\Http\Controllers\Controller;
use App\Models\DonneeIndicateur;
use App\Services\DonneeIndicateurService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Valeurs d'indicateurs : consultation, collecte mobile et validation. */
class DonneeController extends Controller
{
    public function index(Request $request)
    {
        $filtres = $request->validate([
            'indicateur_id' => ['nullable', 'integer'], 'zone_id' => ['nullable', 'integer'],
            'periode_id' => ['nullable', 'integer'], 'nature_donnee_id' => ['nullable', 'integer'],
            'statut' => ['nullable', Rule::in(array_keys(DonneeIndicateur::getStatuts()))],
            'par_page' => ['nullable', 'integer', 'between:1,200'],
        ]);
        $requete = DonneeIndicateur::with('desagregations:id,intitule')->orderByDesc('updated_at');
        if ($request->user() instanceof VisiteurPublic) {
            // Sans compte : ni valeurs rejetées, ni réalisations non validées, ni motifs.
            $requete->where('statut', '<>', 'rejete')
                ->where(fn ($q) => $q->where('nature_donnee_id', '<>', 2)->orWhere('statut', 'valide'));
        }
        foreach (['indicateur_id', 'zone_id', 'periode_id', 'nature_donnee_id', 'statut'] as $champ) {
            $requete->when($filtres[$champ] ?? null, fn ($q, $v) => $q->where($champ, $v));
        }

        $page = $requete->paginate($filtres['par_page'] ?? 50);
        if ($request->user() instanceof VisiteurPublic) {
            $page->getCollection()->each->makeHidden('commentaire_rejet');
        }

        return response()->json($page);
    }

    /** Envoi groupé (synchronisation d'une collecte hors ligne) : tout ou rien. */
    public function store(Request $request, DonneeIndicateurService $service)
    {
        $lignes = $request->validate(
            ['lignes' => ['required', 'array', 'max:500']] + DonneeIndicateurService::regles('lignes.*.')
        )['lignes'];

        $ids = DB::transaction(fn () => array_map(
            fn (array $ligne) => $service->enregistrer($ligne, $ligne['desagregations'] ?? [])->id,
            $lignes
        ));

        return response()->json(['ids' => $ids], 201);
    }

    public function valider(string $id)
    {
        $donnee = DonneeIndicateur::findOrFail($id);
        $donnee->valider();

        return response()->json($donnee);
    }

    public function rejeter(Request $request, string $id)
    {
        $motif = $request->validate(['commentaire_rejet' => ['nullable', 'string', 'max:1000']]);
        $donnee = DonneeIndicateur::findOrFail($id);
        $donnee->rejeter($motif['commentaire_rejet'] ?? null);

        return response()->json($donnee);
    }

    public function destroy(string $id)
    {
        $donnee = DonneeIndicateur::findOrFail($id);
        if ($donnee->estValide()) {
            return response()->json(['message' => 'Une valeur validée ne peut pas être supprimée.'], 422);
        }
        $donnee->delete();

        return response()->noContent();
    }
}
