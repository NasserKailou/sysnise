<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CadreLogique extends Model
{
    use \App\Models\Concerns\SuppressionLogique;

    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
	 
    protected $fillable = [
        'intitule',
        'niveau',
        'cadre_logique_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'cadre_logique_id' => 'integer',
        ];
    }

	
	// Relation parent
    /** Cadre de résultats auquel appartient ce nœud (remonte jusqu'à la racine). */
    public function cadreDeveloppement(): ?CadreDeveloppement
    {
        $noeud = $this;
        $vus = [];
        while ($noeud->cadre_logique_id !== null && ! isset($vus[$noeud->id])) {
            $vus[$noeud->id] = true;
            $parent = $noeud->parent;
            if ($parent === null) {
                break;
            }
            $noeud = $parent;
        }
        $orientation = OrientationCadreDeveloppement::where('cadre_logique_id', $noeud->id)->first();

        return $orientation ? CadreDeveloppement::find($orientation->cadre_developpement_id) : null;
    }

    /** Vrai si $candidat est ce nœud ou l'un de ses descendants. */
    public function contient(int $candidat): bool
    {
        $noeud = self::find($candidat);
        $vus = [];
        while ($noeud !== null && ! isset($vus[$noeud->id])) {
            if ($noeud->id === $this->id) {
                return true;
            }
            $vus[$noeud->id] = true;
            $noeud = $noeud->parent;
        }

        return false;
    }

    public function parent()
    {
        return $this->belongsTo(CadreLogique::class, 'cadre_logique_id');
    }

    // Relation enfants
    public function children()
    {
        return $this->hasMany(CadreLogique::class, 'cadre_logique_id');
    }
	
	public static function getHierarchyByCadreDeveloppement($cadreDeveloppementId)
    {
        $rootCadres = self::whereIn(
            'id',
            OrientationCadreDeveloppement::where('cadre_developpement_id', $cadreDeveloppementId)
                ->pluck('cadre_logique_id')
        )->get();

        $result = [];

        $getChildren = function ($cadres) use (&$getChildren, &$result) {
            foreach ($cadres as $cadre) {
                $result[] = $cadre;
                if ($cadre->children()->exists()) {
                    $getChildren($cadre->children);
                }
            }
        };

        $getChildren($rootCadres);

        return $result;
    }
	
	public static function getProduitsByCadreDeveloppement($cadreDeveloppementId)
	{
		// 1. Récupérer le nœud racine "CMR" lié au cadre de développement
		$root = self::where('intitule', 'CMR')
			->whereIn(
				'id',
				OrientationCadreDeveloppement::where('cadre_developpement_id', $cadreDeveloppementId)
					->pluck('cadre_logique_id')
			)
			->first();

		if (!$root) {
			return collect(); // aucun CMR trouvé
		}

		$result = collect();

		// 2. Parcours récursif pour ne garder que les feuilles
		$traverse = function ($cadre) use (&$traverse, &$result) {

			if (!$cadre->children()->exists()) {
				// c'est un nœud de dernier niveau
				$result->push($cadre);
				return;
			}

			foreach ($cadre->children as $child) {
				$traverse($child);
			}
		};

		// 3. Lancer le parcours depuis CMR
		$traverse($root);

		return $result;
	}
	
	public static function getProduitsNonAssocieByCadreDeveloppement(int $cadreDeveloppementId,$composanteId) 
	{
		// 1. Récupérer le nœud racine "CMR"
		$root = self::where('intitule', 'CMR')
			->whereIn(
				'id',
				OrientationCadreDeveloppement::where('cadre_developpement_id', $cadreDeveloppementId)
					->pluck('cadre_logique_id')
			)
			->with('children') // préchargement
			->first();

		if (!$root) {
			return collect();
		}

		// 2. Récupérer UNE FOIS les produits déjà associés à la composante
		$cadreIdsDejaUtilises = ComposanteProduit::where('composante_id', $composanteId)
			->pluck('produit_id')
			->flip(); // clé = id (lookup O(1))

		$result = collect();

		// 3. Parcours récursif sans requêtes supplémentaires
		$traverse = function ($cadre) use (&$traverse, &$result, $cadreIdsDejaUtilises) {

			// feuille
			if ($cadre->children->isEmpty()) {

				// ne garder que ceux qui ne sont PAS déjà utilisés
				if (!isset($cadreIdsDejaUtilises[$cadre->id])) {
					$result->push($cadre);
				}

				return;
			}

			foreach ($cadre->children as $child) {
				$traverse($child);
			}
		};

		// 4. Lancer le parcours
		$traverse($root);

		return $result;
	}

	public function cadreMesureResultats()
    {
        return $this->hasMany(CadreMesureResultat::class, 'cadre_logique_id');
    }
	
	public function orientations()
	{
		return $this->hasMany(
			OrientationCadreDeveloppement::class,
			'cadre_logique_id'
		);
	}
	
	public function composanteProduit()
	{
		return $this->hasOne(ComposanteProduit::class, 'produit_id');
	}
	
	public function getCheminCompletAttribute()
	{
		return static::cheminCompletDepuisId($this->id) ?? $this->intitule;
	}

	/**
	 * Chemin complet ("Cadre de développement -> Axe -> Résultat -> Produit") pour UN nœud.
	 *
	 * OPTIMISATION : l'ancienne implémentation remontait le parent une relation à la fois (autant de
	 * requêtes que de niveaux), DEUX fois de suite (une pour trouver la racine, une pour reconstruire
	 * le chemin), plus une requête sur orientations()->with('cadreDeveloppement'). Utilisée dans une
	 * boucle (ex. projet/show avec plusieurs cadres logiques), cela multipliait les requêtes par le
	 * nombre de cadres affichés et par leur profondeur.
	 *
	 * Ici, une unique requête SQL récursive (CTE) reconstruit le chemin en une fois. Pour afficher le
	 * chemin de PLUSIEURS cadres à la suite, préférer cheminsCompletsMap() (une seule requête pour tous,
	 * quel que soit leur nombre).
	 */
	public static function cheminCompletDepuisId(int $id): ?string
	{
		return static::cheminsCompletsMap([$id])[$id] ?? null;
	}

	/**
	 * Calcule le chemin complet de plusieurs cadres logiques en UNE seule requête (quels que soient
	 * leur nombre et leur profondeur), au lieu d'appeler l'accessor chemin_complet en boucle.
	 *
	 * Exemple d'utilisation dans un contrôleur avant d'envoyer les données à la vue :
	 *   $chemins = CadreLogique::cheminsCompletsMap($cadres->pluck('id'));
	 *   // puis dans la vue : {{ $chemins[$cadre->id] ?? $cadre->intitule }}
	 *
	 * @param  iterable<int>  $ids  identifiants des cadres logiques dont on veut le chemin
	 * @return array<int, string>   [id => chemin complet]
	 */
	public static function cheminsCompletsMap(iterable $ids): array
	{
		$ids = collect($ids)->filter()->unique()->values();
		if ($ids->isEmpty()) {
			return [];
		}

		$rows = DB::select(<<<'SQL'
			WITH RECURSIVE chemin AS (
				SELECT cl.id, cl.cadre_logique_id, cl.intitule::text AS chemin, cl.id AS racine_id
				FROM cadre_logiques cl
				WHERE cl.cadre_logique_id IS NULL AND cl.deleted_on IS NULL

				UNION ALL

				SELECT c.id, c.cadre_logique_id, p.chemin || ' -> ' || c.intitule, p.racine_id
				FROM cadre_logiques c
				JOIN chemin p ON c.cadre_logique_id = p.id
				WHERE c.deleted_on IS NULL
			)
			SELECT chemin.id, chemin.chemin, cd.intitule AS cadre_developpement
			FROM chemin
			LEFT JOIN orientation_cadre_developpements ocd
				ON ocd.cadre_logique_id = chemin.racine_id AND ocd.deleted_on IS NULL
			LEFT JOIN cadre_developpements cd
				ON cd.id = ocd.cadre_developpement_id AND cd.deleted_on IS NULL
			WHERE chemin.id = ANY(:ids)
			SQL,
			['ids' => '{' . $ids->implode(',') . '}']
		);

		$map = [];
		foreach ($rows as $row) {
			$map[(int) $row->id] = $row->cadre_developpement
				? ($row->cadre_developpement . ' -> ' . $row->chemin)
				: $row->chemin;
		}

		return $map;
	}
}
