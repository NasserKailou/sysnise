<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Base\SauvegardeBase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use RuntimeException;

/** Administration de la base : réservée au super administrateur (voir routes/web/admin.php). */
class BaseDeDonneesController extends Controller
{
    public function __construct(private SauvegardeBase $base)
    {
    }

    public function index()
    {
        return view('admin.base.index', ['sauvegardes' => $this->base->liste()]);
    }

    public function sauvegarder(Request $request)
    {
        return $this->tenter(function () use ($request) {
            set_time_limit(0);
            $nom = $this->base->sauvegarder();
            $this->journal($request, 'sauvegarde', $nom);

            return back()->with('success', "Sauvegarde créée : $nom");
        });
    }

    public function telecharger(string $fichier)
    {
        return $this->tenter(fn () => response()->download($this->base->chemin($fichier)));
    }

    public function supprimer(Request $request, string $fichier)
    {
        return $this->tenter(function () use ($request, $fichier) {
            unlink($this->base->chemin($fichier));
            $this->journal($request, 'suppression de sauvegarde', $fichier);

            return back()->with('success', 'Fichier de sauvegarde supprimé.');
        });
    }

    public function restaurer(Request $request)
    {
        $donnees = $request->validate($this->confirmation('RESTAURER') + [
            'sauvegarde' => ['nullable', 'string', 'required_without:fichier'],
            'fichier' => ['nullable', 'file', 'max:512000', 'required_without:sauvegarde'],
        ], $this->messages());

        return $this->tenter(function () use ($request, $donnees) {
            $nom = $donnees['sauvegarde'] ?? null;

            if ($request->hasFile('fichier')) {
                $nom = 'sysnise_'.date('Ymd_His').'_importee_'.bin2hex(random_bytes(2)).'.dump';
                $request->file('fichier')->move($this->base->dossier(), $nom);
                try {
                    $this->base->verifier($this->base->chemin($nom));
                } catch (RuntimeException $e) {
                    @unlink($this->base->dossier().'/'.$nom);
                    throw $e;
                }
            }

            $securite = $this->base->restaurer($nom);
            $this->journal($request, 'restauration', $nom);

            // La base (donc la table des sessions) a changé : nouvelle connexion obligatoire
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('success', "Base restaurée. L'état précédent est conservé dans $securite.");
        });
    }

    public function vider(Request $request)
    {
        $donnees = $request->validate($this->confirmation('REINITIALISER') + [
            'portee' => ['required', Rule::in(['donnees', 'tout'])],
        ], $this->messages());

        return $this->tenter(function () use ($request, $donnees) {
            $securite = $this->base->vider($donnees['portee'] === 'tout');
            $this->journal($request, 'réinitialisation ('.$donnees['portee'].')', $securite);

            return back()->with('success', "Données effacées. Une sauvegarde a été faite avant : $securite");
        });
    }

    /** Mot de passe de l'administrateur et mot à recopier. */
    private function confirmation(string $mot): array
    {
        return [
            'mot_de_passe' => ['required', 'current_password'],
            'confirmation' => ['required', Rule::in([$mot])],
        ];
    }

    private function messages(): array
    {
        return [
            'mot_de_passe.current_password' => 'Mot de passe incorrect.',
            'confirmation.in' => 'Le mot de confirmation n’est pas celui demandé.',
            'sauvegarde.required_without' => 'Choisissez une sauvegarde ou un fichier.',
            'fichier.required_without' => 'Choisissez une sauvegarde ou un fichier.',
        ];
    }

    private function tenter(callable $action)
    {
        try {
            return $action();
        } catch (RuntimeException $e) {
            report($e);

            return back()->with('error', $e->getMessage());
        }
    }

    private function journal(Request $request, string $action, string $fichier): void
    {
        Log::warning("Base de données : $action", ['utilisateur' => $request->user()?->email, 'fichier' => $fichier, 'ip' => $request->ip()]);
    }
}
