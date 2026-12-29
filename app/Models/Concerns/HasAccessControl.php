<?php

namespace App\Models\Concerns;

use App\Models\Permission;
use App\Models\Role;
use App\Support\Access\AccessManager;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

/**
 * À ajouter au modèle App\Models\User :  use HasAccessControl;
 *
 * Un utilisateur peut avoir plusieurs rôles ; ses droits sont l’union des
 * permissions de tous ses rôles.
 */
trait HasAccessControl
{
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, "role_user");
    }

    public function assignRole($role): static
    {
        if (is_string($role)) {
            $role = Role::firstOrCreate(["name" => $role]);
        }
        $this->roles()->syncWithoutDetaching($role);
        app(AccessManager::class)->flush();

        return $this;
    }

    public function removeRole($role): static
    {
        if (is_string($role)) {
            $role = Role::where("name", $role)->first();
        }
        if ($role) {
            $this->roles()->detach($role);
            app(AccessManager::class)->flush();
        }

        return $this;
    }

    public function syncRoles(array $roleIds): static
    {
        $this->roles()->sync($roleIds);
        app(AccessManager::class)->flush();

        return $this;
    }

    /** Vrai si l’utilisateur possède AU MOINS un des rôles donnés (nom, tableau de noms ou Role). */
    public function hasRole($roles): bool
    {
        $names = collect(is_array($roles) ? $roles : [$roles])
            ->map(fn ($r) => $r instanceof Role ? $r->name : $r);

        return $names->intersect(app(AccessManager::class)->payloadFor($this)["roles"])->isNotEmpty();
    }

    public function isSuperAdmin(): bool
    {
        return app(AccessManager::class)->payloadFor($this)["super"];
    }

    public function hasPermission($permission): bool
    {
        $name = $permission instanceof Permission ? $permission->name : $permission;
        $payload = app(AccessManager::class)->payloadFor($this);

        return $payload["super"] || in_array($name, $payload["permissions"], true);
    }

    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /** Noms de toutes les permissions effectives (union des rôles). */
    public function permissionNames(): array
    {
        return app(AccessManager::class)->payloadFor($this)["permissions"];
    }

    /** @return Collection<int,Permission> */
    public function getAllPermissions(): Collection
    {
        return Permission::query()->whereIn("name", $this->permissionNames())->orderBy("module")->orderBy("name")->get();
    }
}
