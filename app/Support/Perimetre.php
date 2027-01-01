<?php

namespace App\Support;

use App\Models\CadreDeveloppement;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Database\Query\Builder;

/**
 * Profil connecté et périmètre des données (décisions du 10/11/2026).
 *
 * Circuit : le projet saisit → la DEP valide les projets de sa tutelle → la DGPPD valide.
 *
 *   projet   : unité de gestion du projet. Voit les projets auxquels son compte est associé.
 *   dep      : DEP d'un ministère ou d'une institution. Voit les projets de sa tutelle.
 *   dgppd    : DGPPD du MEF. Voit tout le portefeuille national.
 *   lecteur  : décideur ou partenaire. Lecture seule, tout le portefeuille.
 *
 * Correspondance avec la table roles (champ name) : à créer dans la base.
 *   admin, dgppd → dgppd ; dep → dep ; projet → projet ; lecteur → lecteur.
 * Un compte sans rôle reçoit le profil le plus restreint : projet.
 *
 * Le filtre s'applique côté serveur, dans chaque requête. Ne jamais filtrer dans la vue.
 */
class Perimetre
{
    public const PROFILS = [
        'projet'  => ['libelle' => 'Projet ou programme', 'droit' => 'Saisie'],
        'dep'     => ['libelle' => 'DEP du ministère de tutelle', 'droit' => 'Validation ministère'],
        'dgppd'   => ['libelle' => 'DGPPD (MEF)', 'droit' => 'Validation finale'],
        'lecteur' => ['libelle' => 'Décideur ou partenaire', 'droit' => 'Lecture seule'],
    ];

    public function __construct(public User $user)
    {
    }

    public static function pour(?User $user): self
    {
        return new self($user ?? auth()->user());
    }

    public function profil(): string
    {
        if ($this->user instanceof VisiteurPublic) {
            return 'lecteur'; // consultation publique : tout le portefeuille, en lecture
        }

        $roles = $this->user->roles()->pluck('name')->map(fn ($r) => strtolower($r))->all();
        foreach (['admin' => 'dgppd', 'dgppd' => 'dgppd', 'dep' => 'dep', 'lecteur' => 'lecteur', 'projet' => 'projet'] as $role => $profil) {
            if (in_array($role, $roles, true)) {
                return $profil;
            }
        }
        return 'projet';
    }

    public function libelle(): string
    {
        return self::PROFILS[$this->profil()]['libelle'];
    }

    public function droit(): string
    {
        return self::PROFILS[$this->profil()]['droit'];
    }

    public function voitTout(): bool
    {
        return in_array($this->profil(), ['dgppd', 'lecteur'], true);
    }

    public function peutValider(): bool
    {
        return in_array($this->profil(), ['dep', 'dgppd'], true);
    }

    /** Applique le périmètre à une requête sur la table projets (alias par défaut : p). */
    public function filtrerProjets(Builder $q, string $alias = 'p'): Builder
    {
        $uid = $this->user->id;
        return match ($this->profil()) {
            'dep' => $q->where("$alias.institution_tutelle_id", $this->user->institution_tutelle_id),
            'projet' => $q->where(function ($w) use ($alias, $uid) {
                $w->where("$alias.user_id", $uid)
                  ->orWhereIn("$alias.id", function ($s) use ($uid) {
                      $s->select('projet')->from('projet_users')->where('userr', $uid)->whereNull('deleted_on');
                  });
            }),
            default => $q,
        };
    }

    /** Le compte peut-il ouvrir ce projet ? (même règle pour l'écran web et l'API) */
    public function accede(Projet $projet): bool
    {
        return $this->user->isSuperAdmin()
            || $this->voitTout()
            || $this->memeTutelle($projet->institution_tutelle_id)
            || (int) $projet->user_id === (int) $this->user->id
            || $projet->projetUsers()->where('userr', $this->user->id)->exists();
    }

    /** Le compte peut-il ouvrir ce cadre de résultats ? */
    public function accedeAuCadre(CadreDeveloppement $cadre): bool
    {
        return $this->user->isSuperAdmin()
            || $this->voitTout()
            || $this->memeTutelle($cadre->institution_tutelle_id)
            || (int) $cadre->user_id === (int) $this->user->id
            || $cadre->cadreDeveloppementUsers()->where('userr', $this->user->id)->exists()
            || Projet::where('cadre_developpement_id', $cadre->id)->get()->contains(fn (Projet $p) => $this->accede($p));
    }

    private function memeTutelle(mixed $tutelle): bool
    {
        return $tutelle !== null && (int) $tutelle === (int) $this->user->institution_tutelle_id;
    }

    /** Phrase qui décrit le périmètre affiché. */
    public function description(): string
    {
        return match ($this->profil()) {
            'dep' => 'Les projets sous la tutelle de votre ministère ou institution.',
            'projet' => 'Uniquement les projets auxquels votre compte est associé.',
            'lecteur' => 'Tout le portefeuille, en lecture seule.',
            default => 'Tous les projets, tous ministères et institutions.',
        };
    }
}
