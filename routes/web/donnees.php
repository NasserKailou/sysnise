<?php

use App\Http\Controllers\Donnees\ExtractionController;
use App\Http\Controllers\Donnees\SaisieController;
use App\Http\Controllers\Donnees\ValidationController;
use Illuminate\Support\Facades\Route;

Route::controller(SaisieController::class)->prefix('donnee_indicateurs')->group(function () {
    Route::get('create', 'create')->name('donnee_indicateurs.create');
    Route::post('store', 'store')->name('donnee_indicateurs.store');
    Route::get('uploadData', 'formulaireImport')->name('donnee_indicateurs.uploadData.form');
    Route::post('uploadData', 'import')->name('donnee_indicateurs.uploadData');
    Route::get('parametreSaisie', 'parametreSaisie')->name('donneeIndicateur.parametreSaisie.form');
    Route::post('parametreSaisie', 'matrice')->name('donneeIndicateur.parametreSaisie');
    Route::post('matriceSaisie', 'enregistrerMatrice')->name('donneeIndicateur.matriceSaisie.store');
});

Route::controller(ValidationController::class)->prefix('donnee_indicateurs')->name('donneeIndicateur.')->group(function () {
    Route::get('validation', 'enAttente')->name('validation.index');
    Route::get('validees', 'validees')->name('validees.index');
    Route::get('rejetees', 'rejetees')->name('rejetees.index');
    Route::post('valider-global', 'validerSelection')->name('valider.global');
    Route::post('valider-tout', 'validerTout')->name('valider.tout');
    Route::post('rejeter-global', 'rejeterSelection')->name('rejeter.global');
    Route::post('{id}/valider', 'valider')->name('valider');
    Route::post('{id}/rejeter', 'rejeter')->name('rejeter');
});

Route::controller(ExtractionController::class)->group(function () {
    Route::get('donnee_indicateurs/extractionDonnees', 'formulaire')->name('donneeIndicateur.extractionDonnees.form');
    Route::post('donnee_indicateurs/extractionDonnees', 'extraire')->name('donneeIndicateur.extractionDonnees');
    Route::get('afficher_cmr/{cadre_id}', 'cmr')->name('cadre_developpements.cmr.show');
    Route::get('telecharger_cmr/{cadre_id}', 'telechargerCmr')->name('cadre_developpements.cmr.telecharger');
    Route::get('export_data_template', 'modele')->name('donnee_indicateurs.modele');
    Route::get('export_cadre_data_template/{cadre_developpement_id}', 'modeleCadre')->name('export_cadre_data_template');
});
