<?php

namespace App\Support\Access;

use App\Models\Permission;
use App\Models\RoutePermission;
use Illuminate\Support\Facades\Cache;

/**
 * Point central de lecture des droits, avec cache.
 *
 * Le cache est « versionné » : toute modification (rôle, permission,
 * affectation, mapping de route) appelle flush(), ce qui change le numéro de
 * version et invalide d'un coup toutes les entrées.
 */
class AccessManager
{
    private const VERSION_KEY = 'access.version';

    /** Mémoire de la requête en cours (évite de relire le cache). */
    private array $memo = [];

    public function version(): int
    {
        return (int) Cache::get(self::VERSION_KEY, 1);
    }

    public function flush(): void
    {
        Cache::forever(self::VERSION_KEY, $this->version() + 1);
        $this->memo = [];
    }

    /**
     * @return array{roles:string[],permissions:string[],super:bool}
     */
    public function payloadFor($user): array
    {
        $key = 'user.' . $user->getKey();

        if (isset($this->memo[$key])) {
            return $this->memo[$key];
        }

        $cacheKey = 'access.' . $key . '.v' . $this->version();

        return $this->memo[$key] = Cache::rememberForever($cacheKey, function () use ($user) {
            $roles = $user->roles()->get(['roles.id', 'roles.name']);
            $super = $roles->contains('name', config('access.super_admin_role'));

            if ($super) {
                $permissions = Permission::query()->pluck('name');
            } else {
                $permissions = Permission::query()
                    ->whereHas('roles', fn ($q) => $q->whereIn('roles.id', $roles->pluck('id')))
                    ->pluck('name');
            }

            return [
                'roles'       => $roles->pluck('name')->values()->all(),
                'permissions' => $permissions->unique()->values()->all(),
                'super'       => $super,
            ];
        });
    }

    /** Noms de toutes les permissions existantes. */
    public function allPermissionNames(): array
    {
        return $this->memo['all'] ??= Cache::rememberForever(
            'access.permissions.v' . $this->version(),
            fn () => Permission::query()->pluck('name')->all()
        );
    }

    public function permissionExists(string $name): bool
    {
        return in_array($name, $this->allPermissionNames(), true);
    }

    /**
     * Table « clé de route » => nom de permission (ou null si route libre).
     *
     * @return array<string,?string>
     */
    public function routeMap(): array
    {
        return $this->memo['routes'] ??= Cache::rememberForever(
            'access.routes.v' . $this->version(),
            fn () => RoutePermission::query()
                ->leftJoin('permissions', fn ($j) => $j->on('permissions.id', '=', 'route_permissions.permission_id')->whereNull('permissions.deleted_on'))
                ->pluck('permissions.name', 'route_permissions.route_key')
                ->all()
        );
    }

    /** Même règle que le middleware « route.permission », pour masquer les liens interdits. */
    public function peutOuvrir($user, string $routeName): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        $map = $this->routeMap();
        if (! array_key_exists($routeName, $map)) {
            return config('access.unmapped_routes', 'deny') === 'allow';
        }

        return $map[$routeName] === null || $user->hasPermission($map[$routeName]);
    }
}
