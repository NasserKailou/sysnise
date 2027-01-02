<?php

use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

/* Exports Excel complets (un droit distinct pour chacun : Administration > Matrice). */
Route::controller(ExportController::class)->prefix('exports')->group(function () {
    Route::get('projets', 'projets')->name('projets.export_tous');
    Route::get('projets/{projet}', 'projet')->whereNumber('projet')->name('projets.export');
    Route::get('cadres', 'cadres')->name('cadre_developpements.export_tous');
    Route::get('cadres/{cadre_developpement}', 'cadre')->whereNumber('cadre_developpement')->name('cadre_developpements.export');
});
