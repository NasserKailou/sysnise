<?php

/*
|--------------------------------------------------------------------------
| API des applications mobiles — préfixe /api/v1
|--------------------------------------------------------------------------
| Lecture (GET) : sans compte si SYSNISE_API_PUBLIQUE=true (défaut).
| Authentification : POST /api/v1/auth/login puis « Authorization: Bearer <jeton> ».
| Autorisations : mêmes permissions que les écrans web (route.permission).
| Périmètre : mêmes règles que le web (projets et cadres visibles selon le profil).
| Documentation : docs/API.md
*/

use App\Http\Controllers\Api\V1;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('auth/login', [V1\AuthController::class, 'login'])->middleware('throttle:5,1')->name('auth.login');

    // ---- Lecture : ouverte sans compte (SYSNISE_API_PUBLIQUE), ou avec jeton selon les droits.
    Route::middleware(['api.lecture', 'throttle:120,1'])->group(function () {
        // Synchronisation hors ligne : chaque collection est filtrée selon les permissions
        // et le périmètre du compte dans SynchronisationService. sync/lignes ne fait que lire.
        Route::get('sync/etat', [V1\SynchronisationController::class, 'etat'])->name('sync.etat');
        Route::post('sync/lignes', [V1\SynchronisationController::class, 'lignes'])->name('sync.lignes');

        Route::middleware(['route.permission', 'perimetre'])->group(function () {
            Route::get('referentiels', [V1\ReferentielController::class, 'index'])->name('referentiels.index');

            Route::controller(V1\CadreController::class)->prefix('cadres')->name('cadre_developpements.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('{cadre_developpement}', 'show')->name('show');
                Route::get('{cadre_developpement}/arbre', 'arbre')->name('cadres_logiques.index');
                Route::get('{cadre_developpement}/cmr', 'cmr')->name('cmr.show');
            });

            Route::get('indicateurs', [V1\IndicateurController::class, 'index'])->name('indicateurs.index');
            Route::get('indicateurs/{indicateur}', [V1\IndicateurController::class, 'show'])->name('indicateurs.show');

            Route::get('donnees', [V1\DonneeController::class, 'index'])->name('donnee_indicateurs.index');

            Route::controller(V1\ProjetController::class)->group(function () {
                Route::get('projets', 'index')->name('projets.index');
                Route::get('projets/{projet}', 'show')->name('projets.show');
                Route::get('tableau-de-bord', 'tableauDeBord')->name('tableau_bord.global');
                Route::get('tableau-de-bord/projets/{projet}', 'tableauDeBordProjet')->whereNumber('projet')->name('tableau_bord.projet');
            });
        });
    });

    // ---- Compte obligatoire : session et écritures.
    Route::middleware(['auth.api', 'throttle:120,1'])->group(function () {
        Route::get('auth/me', [V1\AuthController::class, 'me'])->name('auth.me');
        Route::post('auth/logout', [V1\AuthController::class, 'logout'])->name('auth.logout');

        Route::middleware(['route.permission', 'perimetre'])
            ->controller(V1\DonneeController::class)->prefix('donnees')->group(function () {
                Route::post('/', 'store')->name('donnee_indicateurs.store');
                Route::post('{id}/valider', 'valider')->name('donneeIndicateur.valider');
                Route::post('{id}/rejeter', 'rejeter')->name('donneeIndicateur.rejeter');
                Route::delete('{id}', 'destroy')->name('donnee_indicateurs.destroy');
            });
    });
});
