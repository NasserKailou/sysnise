<?php

use App\Http\Controllers\Evaluation\EvaluationController;
use App\Http\Controllers\Evaluation\GrilleController;
use Illuminate\Support\Facades\Route;

Route::controller(EvaluationController::class)->prefix('evaluations')->name('evaluations.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::get('classement', 'classement')->name('classement.index');
    Route::get('classement/export', 'exporter')->name('classement.export');

    Route::prefix('{evaluation}')->whereNumber('evaluation')->group(function () {
        Route::get('/', 'show')->name('show');
        Route::put('/', 'update')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
        Route::put('reponses/{critere}', 'repondre')->whereNumber('critere')->name('reponses.update');
        Route::put('analyse', 'analyser')->name('analyse.update');
        Route::post('soumettre', 'soumettre')->name('soumettre');
        Route::post('valider', 'valider')->name('valider');
        Route::post('rejeter', 'rejeter')->name('rejeter');
    });
});

Route::controller(GrilleController::class)->prefix('grilles_evaluation')->name('grilles_evaluation.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');

    Route::prefix('{grille}')->whereNumber('grille')->group(function () {
        Route::get('/', 'show')->name('show');
        Route::put('/', 'update')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
        Route::put('statut', 'statut')->name('statut.update');
        Route::post('dupliquer', 'dupliquer')->name('dupliquer');
        Route::put('classes', 'classes')->name('classes.update');
        Route::put('ordre', 'ordre')->name('ordre.update');
        Route::post('rubriques', 'storeRubrique')->name('rubriques.store');
        Route::put('rubriques/{rubrique}', 'updateRubrique')->whereNumber('rubrique')->name('rubriques.update');
        Route::delete('rubriques/{rubrique}', 'destroyRubrique')->whereNumber('rubrique')->name('rubriques.destroy');
        Route::post('rubriques/{rubrique}/criteres', 'storeCritere')->whereNumber('rubrique')->name('criteres.store');
        Route::put('criteres/{critere}', 'updateCritere')->whereNumber('critere')->name('criteres.update');
        Route::delete('criteres/{critere}', 'destroyCritere')->whereNumber('critere')->name('criteres.destroy');
    });
});
