<?php

namespace App\Models;

use App\Support\Access\AccessManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Lien « route -> fonctionnalité requise ».
 * permission_id NULL = route libre (tout utilisateur connecté).
 */
class RoutePermission extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    use \App\Models\Concerns\SuppressionLogique;

    protected $fillable = ["route_key", "permission_id"];

    protected static function booted(): void
    {
        $flush = fn () => app(AccessManager::class)->flush();
        static::saved($flush);
        static::deleted($flush);
    }

    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class);
    }
}
