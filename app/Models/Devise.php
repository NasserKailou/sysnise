<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devise extends Model
{
    use \App\Models\Concerns\SuppressionLogique;

    /** Tant que ces colonnes la référencent, la ligne ne peut pas être supprimée. */
    protected array $utiliseePar = ['projets.devise_id', 'projet_financement_additionnels.devise_id'];

    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'intitule',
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
        ];
    }
}
