<?php

/*
|--------------------------------------------------------------------------
| Routes web (session + CSRF)
|--------------------------------------------------------------------------
| Règle unique : toute route métier est dans le groupe « auth + route.permission ».
| Le NOM de la route détermine la permission exigée (voir Administration > Routes).
| Après tout ajout de route : php artisan access:sync
| Aucun contrôle de droit ne doit être écrit dans les contrôleurs.
*/

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1')->name('login.post');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'route.permission', 'perimetre'])->group(function () {
    require __DIR__.'/web/accueil.php';
    require __DIR__.'/web/referentiels.php';
    require __DIR__.'/web/cadres.php';
    require __DIR__.'/web/projets.php';
    require __DIR__.'/web/donnees.php';
    require __DIR__.'/web/evaluations.php';
    require __DIR__.'/web/exports.php';
    require __DIR__.'/web/ajax.php';
});

require __DIR__.'/web/admin.php';
