<?php

/*
| Appels AJAX des écrans à arborescence. Les URL « /api/... » sont conservées, mais ces routes
| sont désormais protégées par la session, le jeton CSRF et les permissions.
| L'API des applications mobiles est dans routes/api.php (préfixe /api/v1).
*/

use App\Http\Controllers\Ajax;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->name('ajax.')->group(function () {
    Route::put('cadre_mesure_resultats/{id}/update-parent', [Ajax\CadreLogiqueController::class, 'updateParent'])->name('cadre_logiques.parent.update');
    Route::apiResource('cadre_logiques', Ajax\CadreLogiqueController::class);

    Route::controller(Ajax\MesureController::class)->prefix('cadre_mesure_resultats')->name('cadre_mesure_resultats.')->group(function () {
        Route::post('/', 'store')->name('store');
        Route::post('storeBatch', 'storeBatch')->name('storeBatch');
        Route::post('deleteBatch', 'deleteBatch')->name('deleteBatch');
        Route::get('{cadre_logique}/indicateurs', 'indicateurs')->name('indicateurs.index');
        Route::get('{cadre_logique}/indicateursSelected', 'indicateursAssocies')->name('associes.index');
        Route::delete('{cadre_logique}/{indicateur}', 'destroy')->name('destroy');
    });

    Route::apiResource('composantes', Ajax\ComposanteController::class)->except(['index']);

    Route::controller(Ajax\ComposanteProduitController::class)->prefix('composante_produits')->name('composante_produits.')->group(function () {
        Route::post('/', 'store')->name('store');
        Route::post('storeBatch', 'storeBatch')->name('storeBatch');
        Route::post('deleteBatch', 'deleteBatch')->name('deleteBatch');
        Route::get('{composante}/produitsSelected', 'associes')->name('associes.index');
        Route::get('{projet}/{composante}/produits', 'disponibles')->name('produits.index');
        Route::delete('{composante}/{produit}', 'destroy')->name('destroy');
    });

    Route::get('indicateurs/{indicateur}/{type}', [Ajax\IndicateurController::class, 'desagregations'])
        ->whereNumber('type')->name('indicateurs.desagregations.index');
    Route::apiResource('indicateurs', Ajax\IndicateurController::class);
    Route::apiResource('desagregations', Ajax\DesagregationController::class);
    Route::apiResource('type_desagregations', Ajax\TypeDesagregationController::class);
    Route::apiResource('zones', Ajax\ZoneController::class);
});
