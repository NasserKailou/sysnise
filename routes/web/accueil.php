<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\TableauBordController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/dashboard/export/projets', [DashboardController::class, 'exportProjetsFichierPlat'])->name('dashboard.export.projets');
Route::get('/dashboard/export/cadres', [DashboardController::class, 'exportCadresFichierPlat'])->name('dashboard.export.cadres');

Route::controller(ModuleController::class)->prefix('modules')->name('modules.')->group(function () {
    Route::get('/', 'choix')->name('choix');
    Route::get('/cadres', 'cadres')->name('cadres');
    Route::get('/projets', 'projets')->name('projets');
    Route::get('/apd', 'apd')->name('apd');
});

Route::controller(TableauBordController::class)->prefix('tableau-de-bord')->name('tableau_bord.')->group(function () {
    Route::get('/', 'global')->name('global');
    Route::get('/projet/{projet}', 'projet')->whereNumber('projet')->name('projet');
});
