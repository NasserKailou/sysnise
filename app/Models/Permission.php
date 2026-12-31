<?php

namespace App\Models;

use App\Support\Access\AccessManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Une « fonctionnalité » : ce qu’un rôle peut être autorisé à faire.
 *
 * name   : identifiant technique unique (ex. projets.update)
 * label  : libellé lisible affiché dans l’interface
 * module : regroupement (ex. projets.planFinancements)
 */
class Permission extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    use \App\Models\Concerns\SuppressionLogique;

    protected $fillable = ['name', 'label', 'module', 'description', 'is_system', 'is_auto'];

    protected $casts = [
        'is_system' => 'boolean',
        'is_auto'   => 'boolean',
    ];

    protected static function booted(): void
    {
        $flush = fn () => app(AccessManager::class)->flush();
        static::saved($flush);
        static::deleted($flush);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, "permission_role");
    }

    public function routes(): HasMany
    {
        return $this->hasMany(RoutePermission::class);
    }
}
