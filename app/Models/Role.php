<?php

namespace App\Models;

use App\Support\Access\AccessManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    use \App\Models\Concerns\SuppressionLogique;

    protected $fillable = ["name", "label", "description", "is_system"];

    protected $casts = [
        "is_system" => "boolean",
    ];

    protected static function booted(): void
    {
        $flush = fn () => app(AccessManager::class)->flush();
        static::saved($flush);
        static::deleted($flush);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, "role_user");
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, "permission_role");
    }

    /** Le rôle « super administrateur » possède tous les droits. */
    public function isSuperAdmin(): bool
    {
        return $this->name === config("access.super_admin_role");
    }

    /** Nom affiché : le label s’il existe, sinon le nom technique. */
    public function getDisplayNameAttribute(): string
    {
        return $this->label ?: $this->name;
    }

    public function givePermissionTo($permission): static
    {
        if (is_string($permission)) {
            $permission = Permission::firstOrCreate(["name" => $permission]);
        }
        $this->permissions()->syncWithoutDetaching($permission);
        app(AccessManager::class)->flush();

        return $this;
    }

    public function revokePermissionTo($permission): static
    {
        if (is_string($permission)) {
            $permission = Permission::where("name", $permission)->first();
        }
        if ($permission) {
            $this->permissions()->detach($permission);
            app(AccessManager::class)->flush();
        }

        return $this;
    }
}
