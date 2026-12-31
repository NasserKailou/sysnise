<?php

namespace App\Services;

use App\Models\DonneeIndicateur;
use App\Support\Regle;
use Illuminate\Support\Facades\DB;

/**
 * Point d'entrée UNIQUE de l'écriture des valeurs d'indicateurs (formulaire, matrice,
 * import Excel et API) : mêmes contrôles, même clé métier, même statut.
 */
class DonneeIndicateurService
{
    public const DIMENSIONS = [
        'nature_donnee_id' => 'nature_donnees',
        'indicateur_id' => 'indicateurs',
        'zone_id' => 'zones',
        'periode_id' => 'periodes',
        'source_indicateur_id' => 'source_indicateurs',
        'unite_indicateur_id' => 'unite_indicateurs',
        'commentaire_valeur_indicateur_id' => 'commentaire_valeur_indicateurs',
    ];

    /** Règles de validation d'une valeur ; $prefixe = « lignes.*. » pour un lot. */
    public static function regles(string $prefixe = ''): array
    {
        $regles = [];
        foreach (self::DIMENSIONS as $champ => $table) {
            $regles[$prefixe.$champ] = ['required', 'integer', Regle::existe($table)];
        }
        $regles[$prefixe.'valeur'] = ['required', 'numeric'];
        $regles[$prefixe.'desagregations'] = ['nullable', 'array'];
        $regles[$prefixe.'desagregations.*'] = ['integer', Regle::existe('desagregations')];

        return $regles;
    }

    public static function cleDesagregation(array $identifiants): string
    {
        $identifiants = array_unique(array_map('intval', array_filter($identifiants)));
        sort($identifiants);

        return implode('_', $identifiants);
    }

    /**
     * Crée ou met à jour une valeur (déjà validée). La désagrégation fait partie de son identité.
     * Toute écriture remet la valeur « en attente » de validation.
     */
    public function enregistrer(array $ligne, array $desagregations = []): DonneeIndicateur
    {
        $cle = array_intersect_key($ligne, self::DIMENSIONS) + ['desagregation_cle' => self::cleDesagregation($desagregations)];

        return DB::transaction(function () use ($cle, $ligne) {
            $donnee = DonneeIndicateur::updateOrCreate($cle, [
                'valeur' => $ligne['valeur'],
                'statut' => DonneeIndicateur::STATUT_EN_ATTENTE,
                'commentaire_rejet' => null,
            ]);
            $donnee->desagregations()->sync($cle['desagregation_cle'] === '' ? [] : explode('_', $cle['desagregation_cle']));

            return $donnee;
        });
    }
}
