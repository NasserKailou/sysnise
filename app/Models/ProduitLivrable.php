<?php

namespace App\Models;

use App\Models\Concerns\SuppressionLogique;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Produit livrable rattaché à un nœud du cadre de résultats (table « produits »).
 * À ne pas confondre avec {@see Produit}, qui désigne un nœud de niveau « produit » du cadre.
 */
class ProduitLivrable extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    use SuppressionLogique;

    protected $table = 'produits';

    protected $fillable = [
        'cadre_logique_id', 'intitule', 'annee_debut_prevu', 'annee_fin_prevu', 'duree_travaux', 'cout_prevu',
        'responsable', 'contact_responsable', 'statut_produit_id', 'type_produit_id', 'description',
        'date_debut_realisation', 'date_fin_realisation', 'cout_realisation', 'latitude', 'longitude',
    ];

    public function cadreLogique(): BelongsTo
    {
        return $this->belongsTo(CadreLogique::class);
    }

    public function statutProduit(): BelongsTo
    {
        return $this->belongsTo(StatutProduit::class);
    }

    public function typeProduit(): BelongsTo
    {
        return $this->belongsTo(TypeProduit::class);
    }

    public function pieceJointeProduits(): HasMany
    {
        return $this->hasMany(PieceJointeProduit::class, 'produit_id');
    }

    public function zones(): BelongsToMany
    {
        return $this->belongsToMany(Zone::class, 'produit_zone', 'produit_id', 'zone_id')->withTimestamps();
    }
}
