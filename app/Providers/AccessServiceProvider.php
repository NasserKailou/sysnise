<?php

namespace App\Providers;

use App\Console\Commands\SyncAccessCommand;
use App\Http\Middleware\CheckRoutePermission;
use App\Http\Middleware\PermissionMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Models\Concerns\HasAccessControl;
use App\Support\Access\AccessManager;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AccessServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . "/../../config/access.php", "access");
        $this->app->scoped(AccessManager::class);
    }

    public function boot(): void
    {
        // Alias de middlewares (valable pour Laravel 9, 10, 11 et 12)
        Route::aliasMiddleware("route.permission", CheckRoutePermission::class);
        Route::aliasMiddleware("permission", PermissionMiddleware::class);
        Route::aliasMiddleware("role", RoleMiddleware::class);

        // Gate : @can("projets.update"), $user->can("projets.update"), Gate::allows(...)
        Gate::before(function ($user, string $ability) {
            if (! in_array(HasAccessControl::class, class_uses_recursive($user), true)) {
                return null;
            }

            if ($user->isSuperAdmin()) {
                return true;
            }

            $access = app(AccessManager::class);

            return $access->permissionExists($ability) && $user->hasPermission($ability) ? true : null;
        });

        // @role("admin") ... @endrole
        Blade::if("role", fn (...$roles) => auth()->check() && auth()->user()->hasRole($roles));

        if ($this->app->runningInConsole()) {
            $this->commands([SyncAccessCommand::class]);
        }
    }
}
