<?php

use App\Http\Controllers\IndicateurController;
use App\Http\Controllers\Referentiel;
use App\Http\Controllers\ZoneController;
use Illuminate\Support\Facades\Route;

foreach ([
    'bailleurs' => Referentiel\BailleurController::class,
    'categorie_depenses' => Referentiel\CategorieDepenseController::class,
    'commentaire_valeur_indicateurs' => Referentiel\CommentaireValeurIndicateurController::class,
    'desagregations' => Referentiel\DesagregationController::class,
    'devises' => Referentiel\DeviseController::class,
    'etudes' => Referentiel\EtudeController::class,
    'institution_tutelles' => Referentiel\InstitutionTutelleController::class,
    'nature_donnees' => Referentiel\NatureDonneeController::class,
    'nature_financements' => Referentiel\NatureFinancementController::class,
    'periodes' => Referentiel\PeriodeController::class,
    'population_cibles' => Referentiel\PopulationCibleController::class,
    'priorites' => Referentiel\PrioriteController::class,
    'secteurs' => Referentiel\SecteurController::class,
    'source_financements' => Referentiel\SourceFinancementController::class,
    'source_indicateurs' => Referentiel\SourceIndicateurController::class,
    'statut_activites' => Referentiel\StatutActiviteController::class,
    'statut_financements' => Referentiel\StatutFinancementController::class,
    'statut_produits' => Referentiel\StatutProduitController::class,
    'statut_projets' => Referentiel\StatutProjetController::class,
    'type_activites' => Referentiel\TypeActiviteController::class,
    'type_desagregations' => Referentiel\TypeDesagregationController::class,
    'type_produits' => Referentiel\TypeProduitController::class,
    'unite_indicateurs' => Referentiel\UniteIndicateurController::class,
] as $uri => $controleur) {
    // Export et import Excel (déclarés avant la ressource : « export » n'est pas un identifiant)
    $nom = ['source_indicateurs' => 'sourceIndicateurs', 'unite_indicateurs' => 'uniteIndicateurs'][$uri] ?? $uri;
    Route::get("$uri/export", [$controleur, 'export'])->name("$uri.export");
    Route::post("$uri/upload", [$controleur, 'upload'])->name("$nom.upload");

    Route::resource($uri, $controleur);
}

Route::controller(ZoneController::class)->prefix('zones')->name('zones.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/export', 'export')->name('export');
    Route::get('/upload', 'showUploadForm')->name('showUploadForm');
    Route::post('/upload', 'upload')->name('upload');
});

Route::controller(IndicateurController::class)->prefix('indicateurs')->name('indicateurs.')->group(function () {
    Route::get('/upload', 'showUploadForm')->name('upload.form');
    Route::post('/upload', 'upload')->name('upload');
    Route::get('/{indicateur}/desagregation', 'showDesagregationForm')->name('desagregation.form');
});
