<?php

use App\Http\Controllers\PieceJointeController;
use App\Http\Controllers\Projet\BudgetController;
use App\Http\Controllers\Projet\ClotureController;
use App\Http\Controllers\Projet\ComposanteController;
use App\Http\Controllers\Projet\EtudeController;
use App\Http\Controllers\Projet\PlanFinancementController;
use App\Http\Controllers\Projet\PopulationCibleController;
use App\Http\Controllers\Projet\ProjetController;
use App\Http\Controllers\Projet\RechercheFinancementController;
use App\Http\Controllers\Projet\SuiviFinancierController;
use App\Http\Controllers\ProjetGovernanceController;
use Illuminate\Support\Facades\Route;

Route::post('projets/associer', [ProjetController::class, 'associer'])->name('projets.associer');
Route::delete('projets/associations/{association}', [ProjetController::class, 'dissocier'])->name('projets.dissocier');

Route::controller(SuiviFinancierController::class)->prefix('projets')->name('projets.')->group(function () {
    Route::put('prorogation/{prorogation}', 'updateProrogation')->name('prorogation.update');
    Route::delete('prorogation/{prorogation}', 'destroyProrogation')->name('prorogation.destroy');
    Route::put('financement/{financement}', 'updateFinancement')->name('financement.update');
    Route::delete('financement/{financement}', 'destroyFinancement')->name('financement.destroy');
});

Route::resource('projets', ProjetController::class);

Route::prefix('projets/{parent}/piece_jointe_projets')->name('projets.piece_jointe_projets.')->group(function () {
    Route::post('/', [PieceJointeController::class, 'store'])->name('store')->defaults('cible', 'projet');
    Route::delete('{piece}', [PieceJointeController::class, 'destroy'])->name('destroy')->defaults('cible', 'projet');
});

Route::prefix('projets/{projet}')->name('projets.')->group(function () {
    // Fiche, cadre de résultats, utilisateurs associés
    Route::controller(ProjetController::class)->group(function () {
        Route::get('cadreProjet', 'cadreProjet')->name('cadreProjet');
        Route::post('cadreProjet', 'storeCadreProjet')->name('storeCadreProjet');
        Route::get('editCadreProjet', 'editCadreProjet')->name('editCadreProjet');
        Route::post('editCadreProjet', 'updateCadreProjet')->name('updateCadreProjet');
        Route::get('association', 'association')->name('association');
        Route::get('viewAssociations', 'viewAssociations')->name('viewAssociations');
    });

    Route::controller(SuiviFinancierController::class)->group(function () {
        Route::post('prorogation', 'storeProrogation')->name('prorogation.store');
        Route::post('financement', 'storeFinancement')->name('financement.store');
    });

    Route::controller(ComposanteController::class)->group(function () {
        Route::get('composantes', 'index')->name('composantes.index');
        Route::get('composantes_upload', 'showUploadForm')->name('composantes.showUploadForm');
        Route::post('composantes_upload', 'upload')->name('composantes.upload');
    });

    Route::controller(PopulationCibleController::class)->group(function () {
        Route::get('populationCibles', 'index')->name('populationCibles');
        Route::post('populationCibles', 'store')->name('populationCibles.store');
        Route::get('editPopulationCibles/{populationCible}', 'edit')->name('populationCibles.edit');
        Route::post('editPopulationCibles/{populationCible}', 'update')->name('populationCibles.update');
        Route::delete('populationCibles/{populationCible}', 'destroy')->name('populationCibles.destroy');
    });

    Route::controller(EtudeController::class)->group(function () {
        Route::get('etudeDisponibles', 'disponibles')->name('etudeDisponibles');
        Route::post('etudeDisponibles', 'storeDisponible')->name('etudeDisponibles.store');
        Route::delete('etudeDisponibles/{etude}', 'destroyDisponible')->name('etudeDisponibles.destroy');
        Route::get('etudeEnvisagees', 'envisagees')->name('etudeEnvisagees');
        Route::post('etudeEnvisagees', 'storeEnvisagee')->name('etudeEnvisagees.store');
        Route::get('editEtudeEnvisagees/{etude}/{sourceFinancement}', 'editEnvisagee')->name('etudeEnvisagees.edit');
        Route::post('editEtudeEnvisagees/{etude}/{sourceFinancement}', 'updateEnvisagee')->name('etudeEnvisagees.update');
        Route::delete('etudeEnvisagees/{etude}/{sourceFinancement}', 'destroyEnvisagee')->name('etudeEnvisagees.destroy');
    });

    Route::controller(RechercheFinancementController::class)->group(function () {
        $cle = '{bailleur}/{sourceFinancement}/{statutFinancement}/{natureFinancement}';
        Route::get('rechercheFinancements', 'index')->name('rechercheFinancements');
        Route::post('rechercheFinancements', 'store')->name('rechercheFinancements.store');
        Route::get("editRechercheFinancements/{$cle}", 'edit')->name('rechercheFinancements.edit');
        Route::post('editrechercheFinancements', 'update')->name('rechercheFinancements.update');
        Route::delete("rechercheFinancements/{$cle}", 'destroy')->name('rechercheFinancements.destroy');
    });

    Route::controller(PlanFinancementController::class)->group(function () {
        Route::get('planFinancements', 'index')->name('planFinancements');
        Route::post('planFinancements', 'store')->name('planFinancements.store');
        Route::get('editPlanFinancements/{planFinancement}', 'edit')->name('planFinancements.edit');
        Route::post('editplanFinancements/{planFinancement}', 'update')->name('planFinancements.update');
        Route::delete('planFinancements/{planFinancement}', 'destroy')->name('planFinancements.destroy');
    });

    // Vues simplifiées des financements
    Route::get('financementParComposante', [PlanFinancementController::class, 'parAxe'])->name('financementParComposante')->defaults('axe', 'composante');
    Route::post('financementParComposante', [PlanFinancementController::class, 'storeParAxe'])->name('financementParComposante.store')->defaults('axe', 'composante');
    Route::get('editFinancementParComposante/{composante_id}', [PlanFinancementController::class, 'editParAxe'])->name('financementParComposante.edit')->defaults('axe', 'composante');
    Route::post('editFinancementParComposante/{planFinancement}', [PlanFinancementController::class, 'updateParAxe'])->name('financementParComposante.update')->defaults('axe', 'composante');
    Route::delete('financementParComposante/{composante_id}', [PlanFinancementController::class, 'destroyParAxe'])->name('financementParComposante.destroy')->defaults('axe', 'composante');
    Route::get('financementParCategorieDepense', [PlanFinancementController::class, 'parAxe'])->name('financementParCategorieDepense')->defaults('axe', 'categorie');
    Route::post('financementParCategorieDepense', [PlanFinancementController::class, 'storeParAxe'])->name('financementParCategorieDepense.store')->defaults('axe', 'categorie');
    Route::get('editFinancementParCategorieDepense/{categorie_depense_id}', [PlanFinancementController::class, 'editParAxe'])->name('financementParCategorieDepense.edit')->defaults('axe', 'categorie');
    Route::post('editFinancementParCategorieDepense/{planFinancement}', [PlanFinancementController::class, 'updateParAxe'])->name('financementParCategorieDepense.update')->defaults('axe', 'categorie');
    Route::delete('financementParCategorieDepense/{categorie_depense_id}', [PlanFinancementController::class, 'destroyParAxe'])->name('financementParCategorieDepense.destroy')->defaults('axe', 'categorie');
    Route::get('financementParBailleur', [PlanFinancementController::class, 'parAxe'])->name('financementParBailleur')->defaults('axe', 'bailleur');
    Route::post('financementParBailleur', [PlanFinancementController::class, 'storeParAxe'])->name('financementParBailleur.store')->defaults('axe', 'bailleur');
    Route::get('editFinancementParBailleur/{bailleur_id}', [PlanFinancementController::class, 'editParAxe'])->name('financementParBailleur.edit')->defaults('axe', 'bailleur');
    Route::post('editFinancementParBailleur/{planFinancement}', [PlanFinancementController::class, 'updateParAxe'])->name('financementParBailleur.update')->defaults('axe', 'bailleur');
    Route::delete('financementParBailleur/{bailleur_id}', [PlanFinancementController::class, 'destroyParAxe'])->name('financementParBailleur.destroy')->defaults('axe', 'bailleur');

    // Montants annuels : budgétisés, prévus, dépensés
    Route::get('budgetAnnuel/{planFinancement}', [BudgetController::class, 'index'])->name('planFinancements.budgetAnnuel')->defaults('type', 'budgetise');
    Route::post('budgetAnnuel/{planFinancement}', [BudgetController::class, 'store'])->name('planFinancements.budgetAnnuel.store')->defaults('type', 'budgetise');
    Route::get('editBudgetAnnuel/{budgetAnnuel}', [BudgetController::class, 'edit'])->name('planFinancements.budgetAnnuel.edit')->defaults('type', 'budgetise');
    Route::post('editbudgetAnnuel/{budgetAnnuel}', [BudgetController::class, 'update'])->name('planFinancements.budgetAnnuel.update')->defaults('type', 'budgetise');
    Route::delete('budgetAnnuel/{budgetAnnuel}', [BudgetController::class, 'destroy'])->name('planFinancements.budgetAnnuel.destroy')->defaults('type', 'budgetise');
    Route::get('budgetAnnuelPrevu/{planFinancement}', [BudgetController::class, 'index'])->name('planFinancements.budgetAnnuelPrevu')->defaults('type', 'prevu');
    Route::post('budgetAnnuelPrevu/{planFinancement}', [BudgetController::class, 'store'])->name('planFinancements.budgetAnnuelPrevu.store')->defaults('type', 'prevu');
    Route::get('editBudgetAnnuelPrevu/{budgetAnnuelPrevu}', [BudgetController::class, 'edit'])->name('planFinancements.budgetAnnuelPrevu.edit')->defaults('type', 'prevu');
    Route::post('editbudgetAnnuelPrevu/{budgetAnnuelPrevu}', [BudgetController::class, 'update'])->name('planFinancements.budgetAnnuelPrevu.update')->defaults('type', 'prevu');
    Route::delete('budgetAnnuelPrevu/{budgetAnnuelPrevu}', [BudgetController::class, 'destroy'])->name('planFinancements.budgetAnnuelPrevu.destroy')->defaults('type', 'prevu');
    Route::get('budgetAnnuelDepense/{planFinancement}', [BudgetController::class, 'index'])->name('planFinancements.budgetAnnuelDepense')->defaults('type', 'depense');
    Route::post('budgetAnnuelDepense/{planFinancement}', [BudgetController::class, 'store'])->name('planFinancements.budgetAnnuelDepense.store')->defaults('type', 'depense');
    Route::get('editBudgetAnnuelDepense/{budgetAnnuelDepense}', [BudgetController::class, 'edit'])->name('planFinancements.budgetAnnuelDepense.edit')->defaults('type', 'depense');
    Route::post('editbudgetAnnuelDepense/{budgetAnnuelDepense}', [BudgetController::class, 'update'])->name('planFinancements.budgetAnnuelDepense.update')->defaults('type', 'depense');
    Route::delete('budgetAnnuelDepense/{budgetAnnuelDepense}', [BudgetController::class, 'destroy'])->name('planFinancements.budgetAnnuelDepense.destroy')->defaults('type', 'depense');

    Route::controller(ClotureController::class)->group(function () {
        Route::get('clotureProjets', 'index')->name('clotureProjets');
        Route::post('clotureProjets', 'store')->name('clotureProjets.store');
        Route::get('editClotureProjets/{clotureProjet}', 'edit')->name('clotureProjets.edit');
        Route::post('editClotureProjets/{clotureProjet}', 'update')->name('clotureProjets.update');
        Route::delete('clotureProjets/{clotureProjet}', 'destroy')->name('clotureProjets.destroy');
    });

    // Gouvernance : pilotage, audits, problèmes, recommandations
    Route::controller(ProjetGovernanceController::class)->prefix('governance')->name('governance.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('pilotage', 'updatePilotage')->name('pilotage.update');
        Route::post('pilotage/sessions', 'storeSession')->name('sessions.store');
        Route::delete('pilotage/sessions/{session}', 'destroySession')->name('sessions.destroy');
        Route::post('pilotage/sessions/{session}/recommandations', 'storeSessionRecommandation')->name('sessions.recommandations.store');
        Route::patch('pilotage/recommandations/{recommandation}/toggle', 'toggleSessionRecommandation')->name('sessions.recommandations.toggle');
        Route::delete('pilotage/recommandations/{recommandation}', 'destroySessionRecommandation')->name('sessions.recommandations.destroy');
        Route::put('audit', 'updateAudit')->name('audit.update');
        Route::post('audit/exercices', 'storeAuditExercice')->name('audit.exercices.store');
        Route::delete('audit/exercices/{exercice}', 'destroyAuditExercice')->name('audit.exercices.destroy');
        Route::post('audit/exercices/{exercice}/recommandations', 'storeAuditRecommandation')->name('audit.recommandations.store');
        Route::patch('audit/recommandations/{recommandation}/toggle', 'toggleAuditRecommandation')->name('audit.recommandations.toggle');
        Route::delete('audit/recommandations/{recommandation}', 'destroyAuditRecommandation')->name('audit.recommandations.destroy');
        Route::post('problemes', 'storeProbleme')->name('problemes.store');
        Route::delete('problemes/{probleme}', 'destroyProbleme')->name('problemes.destroy');
        Route::post('problemes/{probleme}/solutions', 'storeSolution')->name('problemes.solutions.store');
        Route::delete('solutions/{solution}', 'destroySolution')->name('solutions.destroy');
        Route::post('recommandations', 'storeRecommandation')->name('recommandations.store');
        Route::delete('recommandations/{recommandation}', 'destroyRecommandation')->name('recommandations.destroy');
    });
});
