<?php

use App\Http\Controllers\AgriculteurController;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\DemandeSapeurController;
use App\Http\Controllers\FichierController;
use App\Http\Controllers\MonitoringTunnelController;
use App\Http\Controllers\OrganisationAgriculteursController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\OrganisationDemandeController;
use App\Http\Controllers\ReferenceAgriculteurController;
use App\Http\Controllers\ReferenceController;
use App\Http\Controllers\SapeurController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v2', 'middleware' => ['auth:sanctum']], function () {

    // Routes communes (session ou token)
    Route::get('/user', fn (Request $request) => $request->user());
    Route::resource('organisations', OrganisationController::class)->only(['index']);

    // Routes réservées aux admins (session admin OU token admin sans organisation)
    Route::group(['middleware' => ['require.admin']], function () {
        Route::put('demandes/{demande}/statut', [DemandeController::class, 'statut'])->name('demandes.statut');
        Route::resource('organisations', OrganisationController::class)->only(['show', 'store', 'update', 'destroy']);
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('references', ReferenceController::class)->only(['store']);
        Route::put('sapeurs/{sapeur}/traite', [SapeurController::class, 'traite'])->name('sapeurs.traite');

        Route::resource('references-agriculteurs', ReferenceAgriculteurController::class)->only(['store']);

        // Fichiers - gestion pour admins
        Route::resource('fichiers', FichierController::class)->only(['store', 'destroy']);
        Route::post('fichiers/{fichier}', [FichierController::class, 'update'])->name('fichiers.update');
        Route::put('fichiers', [FichierController::class, 'bulkUpload'])->name('fichiers.bulk-upload');

        Route::resource('organisations.demandes', OrganisationDemandeController::class)->only(['index']);
        Route::get('organisations/{organisationId}/agriculteurs', [OrganisationAgriculteursController::class, 'index'])->name('organisations.agriculteurs.index');
        Route::get('organisations/{organisationId}/latest-demande', [OrganisationDemandeController::class, 'latest'])->name('demandes.latest');
    });

    // Routes nécessitant une organisation (session user OU token avec organisation:{id})
    Route::group(['middleware' => ['require.org']], function () {
        // Avant la ressource : sinon « listes » serait interprété comme {agriculteur}
        Route::put('agriculteurs/listes', [AgriculteurController::class, 'renommerListe'])->name('agriculteurs.listes.renommer');
        Route::resource('agriculteurs', AgriculteurController::class)->only(['store', 'update', 'destroy']);
        Route::put('agriculteurs/{agriculteur}/tri', [AgriculteurController::class, 'tri'])->name('agriculteurs.tri');
        Route::resource('demandes', DemandeController::class)->only(['store', 'update', 'destroy']);
        Route::resource('demandes.sapeurs', DemandeSapeurController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    // Routes avec organisation optionnelle (admin sans org OU user avec org)
    Route::group(['middleware' => ['optional.org']], function () {
        Route::resource('agriculteurs', AgriculteurController::class)->only(['index', 'show']);
        Route::resource('demandes', DemandeController::class)->only(['index', 'show']);
        Route::resource('fichiers', FichierController::class)->only(['index', 'show']);
        Route::resource('references', ReferenceController::class)->only(['index', 'show']);
        Route::resource('references-agriculteurs', ReferenceAgriculteurController::class)->only(['index', 'show']);

        Route::get('organisations/{organisationId}/reference', [ReferenceController::class, 'showByOrganisation'])->name('organisation.references.show');
        Route::get('organisations/{organisationId}/reference-agriculteurs', [ReferenceAgriculteurController::class, 'showByOrganisation'])->name('organisation.references-agriculteurs.show');
    });

    // Routes de gestion des tokens
    Route::resource('tokens', ApiTokenController::class)->only(['index', 'show', 'destroy']);

    // Création de tokens avec validation spéciale (session uniquement)
    Route::post('tokens', [ApiTokenController::class, 'store'])
        ->middleware(['validate.token'])
        ->name('tokens.store');
});

// Relais Sentry/Bugsink pour le frontend (voir MonitoringTunnelController), appelé avant toute
// authentification possible (ex: erreur sur la page de login) donc hors du groupe auth:sanctum.
Route::post('monitoring-tunnel', [MonitoringTunnelController::class, 'store'])->name('monitoring-tunnel.store');
