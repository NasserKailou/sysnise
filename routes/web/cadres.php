<?php

use App\Http\Controllers\Cadre\ActiviteController;
use App\Http\Controllers\Cadre\CadreDeveloppementController;
use App\Http\Controllers\Cadre\CadreLogiqueController;
use App\Http\Controllers\Cadre\FinancementController;
use App\Http\Controllers\Cadre\HypotheseRisqueController;
use App\Http\Controllers\Cadre\ProduitController;
use App\Http\Controllers\PieceJointeController;
use Illuminate\Support\Facades\Route;

Route::controller(CadreDeveloppementController::class)->prefix('cadre_developpements')->name('cadre_developpements.')->group(function () {
    Route::post('associer', 'associer')->name('associer');
    Route::delete('associations/{association}', 'dissocier')->name('dissocier');
    Route::get('{cadre}/association', 'association')->name('association');
    Route::get('{cadre}/viewAssociations', 'viewAssociations')->name('viewAssociations');
});
Route::resource('cadre_developpements', CadreDeveloppementController::class);

Route::prefix('cadre_developpements/{parent}/piece_jointes')->name('cadre_developpements.piece_jointes.')->group(function () {
    Route::post('/', [PieceJointeController::class, 'store'])->name('store')->defaults('cible', 'cadre');
    Route::delete('{piece}', [PieceJointeController::class, 'destroy'])->name('destroy')->defaults('cible', 'cadre');
});

Route::prefix('cadre_developpements/{cadre_developpement}')->name('cadre_developpements.')->group(function () {
    Route::get('cadres_logiques', [CadreLogiqueController::class, 'index'])->name('cadres_logiques.index');
    Route::get('cadres_logiques_upload', [CadreLogiqueController::class, 'showUploadForm'])->name('cadres_logiques.showUploadForm');
    Route::post('cadres_logiques_upload', [CadreLogiqueController::class, 'upload'])->name('cadres_logiques.upload');

    // Financement par bailleur
    Route::get('financementParBailleur', [FinancementController::class, 'index'])->name('financementParBailleur')->defaults('par', 'bailleur');
    Route::post('financementParBailleur', [FinancementController::class, 'store'])->name('financementParBailleur.store')->defaults('par', 'bailleur');
    Route::get('editFinancementParBailleur/{financementParBailleur}', [FinancementController::class, 'edit'])->name('financementParBailleur.edit')->defaults('par', 'bailleur');
    Route::post('editFinancementParBailleur/{financementParBailleur}', [FinancementController::class, 'update'])->name('financementParBailleur.update')->defaults('par', 'bailleur');
    Route::delete('destroyFinancementParBailleur/{financementParBailleur}', [FinancementController::class, 'destroy'])->name('financementParBailleur.destroy')->defaults('par', 'bailleur');
    Route::get('montantMobiliseFB/{financementParBailleur}', [FinancementController::class, 'montants'])->name('financementParBailleur.montantMobilise')->defaults('par', 'bailleur')->defaults('montant', 'mobilise');
    Route::post('montantMobiliseFB/{financementParBailleur}', [FinancementController::class, 'storeMontant'])->name('financementParBailleur.montantMobilise.store')->defaults('par', 'bailleur')->defaults('montant', 'mobilise');
    Route::get('editMontantMobiliseFB/{montantMobilise}', [FinancementController::class, 'editMontant'])->name('financementParBailleur.montantMobilise.edit')->defaults('par', 'bailleur')->defaults('montant', 'mobilise');
    Route::post('editMontantMobiliseFB/{montantMobilise}', [FinancementController::class, 'updateMontant'])->name('financementParBailleur.montantMobilise.update')->defaults('par', 'bailleur')->defaults('montant', 'mobilise');
    Route::delete('montantMobiliseFB/{montantMobilise}', [FinancementController::class, 'destroyMontant'])->name('financementParBailleur.montantMobilise.destroy')->defaults('par', 'bailleur')->defaults('montant', 'mobilise');
    Route::get('montantConsommeFB/{financementParBailleur}', [FinancementController::class, 'montants'])->name('financementParBailleur.montantConsomme')->defaults('par', 'bailleur')->defaults('montant', 'consomme');
    Route::post('montantConsommeFB/{financementParBailleur}', [FinancementController::class, 'storeMontant'])->name('financementParBailleur.montantConsomme.store')->defaults('par', 'bailleur')->defaults('montant', 'consomme');
    Route::get('editMontantConsommeFB/{montantConsomme}', [FinancementController::class, 'editMontant'])->name('financementParBailleur.montantConsomme.edit')->defaults('par', 'bailleur')->defaults('montant', 'consomme');
    Route::post('editMontantConsommeFB/{montantConsomme}', [FinancementController::class, 'updateMontant'])->name('financementParBailleur.montantConsomme.update')->defaults('par', 'bailleur')->defaults('montant', 'consomme');
    Route::delete('montantConsommeFB/{montantConsomme}', [FinancementController::class, 'destroyMontant'])->name('financementParBailleur.montantConsomme.destroy')->defaults('par', 'bailleur')->defaults('montant', 'consomme');
    Route::get('montantRechercheFB/{financementParBailleur}', [FinancementController::class, 'montants'])->name('financementParBailleur.montantRecherche')->defaults('par', 'bailleur')->defaults('montant', 'recherche');
    Route::post('montantRechercheFB/{financementParBailleur}', [FinancementController::class, 'storeMontant'])->name('financementParBailleur.montantRecherche.store')->defaults('par', 'bailleur')->defaults('montant', 'recherche');
    Route::get('editMontantRechercheFB/{montantRecherche}', [FinancementController::class, 'editMontant'])->name('financementParBailleur.montantRecherche.edit')->defaults('par', 'bailleur')->defaults('montant', 'recherche');
    Route::post('editMontantRechercheFB/{montantRecherche}', [FinancementController::class, 'updateMontant'])->name('financementParBailleur.montantRecherche.update')->defaults('par', 'bailleur')->defaults('montant', 'recherche');
    Route::delete('montantRechercheFB/{montantRecherche}', [FinancementController::class, 'destroyMontant'])->name('financementParBailleur.montantRecherche.destroy')->defaults('par', 'bailleur')->defaults('montant', 'recherche');

    // Financement par resultat
    Route::get('financementParResultat', [FinancementController::class, 'index'])->name('financementParResultat')->defaults('par', 'resultat');
    Route::post('financementParResultat', [FinancementController::class, 'store'])->name('financementParResultat.store')->defaults('par', 'resultat');
    Route::get('editFinancementParResultat/{financementParResultat}', [FinancementController::class, 'edit'])->name('financementParResultat.edit')->defaults('par', 'resultat');
    Route::post('editFinancementParResultat/{financementParResultat}', [FinancementController::class, 'update'])->name('financementParResultat.update')->defaults('par', 'resultat');
    Route::delete('destroyFinancementParResultat/{financementParResultat}', [FinancementController::class, 'destroy'])->name('financementParResultat.destroy')->defaults('par', 'resultat');
    Route::get('montantMobiliseFR/{financementParResultat}', [FinancementController::class, 'montants'])->name('financementParResultat.montantMobilise')->defaults('par', 'resultat')->defaults('montant', 'mobilise');
    Route::post('montantMobiliseFR/{financementParResultat}', [FinancementController::class, 'storeMontant'])->name('financementParResultat.montantMobilise.store')->defaults('par', 'resultat')->defaults('montant', 'mobilise');
    Route::get('editMontantMobiliseFR/{montantMobilise}', [FinancementController::class, 'editMontant'])->name('financementParResultat.montantMobilise.edit')->defaults('par', 'resultat')->defaults('montant', 'mobilise');
    Route::post('editMontantMobiliseFR/{montantMobilise}', [FinancementController::class, 'updateMontant'])->name('financementParResultat.montantMobilise.update')->defaults('par', 'resultat')->defaults('montant', 'mobilise');
    Route::delete('montantMobiliseFR/{montantMobilise}', [FinancementController::class, 'destroyMontant'])->name('financementParResultat.montantMobilise.destroy')->defaults('par', 'resultat')->defaults('montant', 'mobilise');
    Route::get('montantConsommeFR/{financementParResultat}', [FinancementController::class, 'montants'])->name('financementParResultat.montantConsomme')->defaults('par', 'resultat')->defaults('montant', 'consomme');
    Route::post('montantConsommeFR/{financementParResultat}', [FinancementController::class, 'storeMontant'])->name('financementParResultat.montantConsomme.store')->defaults('par', 'resultat')->defaults('montant', 'consomme');
    Route::get('editMontantConsommeFR/{montantConsomme}', [FinancementController::class, 'editMontant'])->name('financementParResultat.montantConsomme.edit')->defaults('par', 'resultat')->defaults('montant', 'consomme');
    Route::post('editMontantConsommeFR/{montantConsomme}', [FinancementController::class, 'updateMontant'])->name('financementParResultat.montantConsomme.update')->defaults('par', 'resultat')->defaults('montant', 'consomme');
    Route::delete('montantConsommeFR/{montantConsomme}', [FinancementController::class, 'destroyMontant'])->name('financementParResultat.montantConsomme.destroy')->defaults('par', 'resultat')->defaults('montant', 'consomme');
    Route::get('montantRechercheFR/{financementParResultat}', [FinancementController::class, 'montants'])->name('financementParResultat.montantRecherche')->defaults('par', 'resultat')->defaults('montant', 'recherche');
    Route::post('montantRechercheFR/{financementParResultat}', [FinancementController::class, 'storeMontant'])->name('financementParResultat.montantRecherche.store')->defaults('par', 'resultat')->defaults('montant', 'recherche');
    Route::get('editMontantRechercheFR/{montantRecherche}', [FinancementController::class, 'editMontant'])->name('financementParResultat.montantRecherche.edit')->defaults('par', 'resultat')->defaults('montant', 'recherche');
    Route::post('editMontantRechercheFR/{montantRecherche}', [FinancementController::class, 'updateMontant'])->name('financementParResultat.montantRecherche.update')->defaults('par', 'resultat')->defaults('montant', 'recherche');
    Route::delete('montantRechercheFR/{montantRecherche}', [FinancementController::class, 'destroyMontant'])->name('financementParResultat.montantRecherche.destroy')->defaults('par', 'resultat')->defaults('montant', 'recherche');
});

Route::resource('cadre_logiques.hypothese_risques', HypotheseRisqueController::class)->except(['create', 'show']);
Route::resource('cadre_logiques.produits', ProduitController::class)->except(['create']);
Route::resource('cadre_logiques.activites', ActiviteController::class)->except(['create']);

foreach (['activite' => 'activites', 'produit' => 'produits'] as $cible => $prefixe) {
    Route::post("{$prefixe}/{parent}/piece_jointes", [PieceJointeController::class, 'store'])
        ->name("{$prefixe}.piece_jointe_{$prefixe}.store")->defaults('cible', $cible);
    Route::delete("{$prefixe}/{parent}/piece_jointes/{piece}", [PieceJointeController::class, 'destroy'])
        ->name("{$prefixe}.piece_jointe_{$prefixe}.destroy")->defaults('cible', $cible);
}
