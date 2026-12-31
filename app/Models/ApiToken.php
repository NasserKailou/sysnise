<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Jeton d'accès d'une application mobile. Seule son empreinte est stockée.
 * La déconnexion fait expirer le jeton (aucune ligne n'est effacée).
 */
class ApiToken extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    public const DUREE_JOURS = 90;

    protected $fillable = ['user_id', 'appareil', 'empreinte', 'dernier_usage', 'expire_le'];

    protected $hidden = ['empreinte'];

    protected function casts(): array
    {
        return ['dernier_usage' => 'datetime', 'expire_le' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return string Le jeton en clair, affiché une seule fois. */
    public static function creer(User $user, string $appareil): string
    {
        $jeton = Str::random(64);
        self::create([
            'user_id' => $user->id,
            'appareil' => $appareil,
            'empreinte' => hash('sha256', $jeton),
            'expire_le' => now()->addDays(self::DUREE_JOURS),
        ]);

        return $jeton;
    }

    public static function trouver(?string $jeton): ?self
    {
        if ($jeton === null || $jeton === '') {
            return null;
        }

        return self::where('empreinte', hash('sha256', $jeton))
            ->where(fn ($q) => $q->whereNull('expire_le')->orWhere('expire_le', '>', now()))
            ->first();
    }
}
