<?php

use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\DemandeSapeurController;
use App\Http\Controllers\FichierController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\ReferenceController;
use App\Http\Controllers\SapeurController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'v2', 'middleware' => ['auth:sanctum']], function () {
    Route::get('/user', fn(Request $request) => $request->user());

    Route::resource('tokens', ApiTokenController::class)->only(['index', 'store', 'show', 'destroy']);

    Route::resource('demandes', DemandeController::class)->only(['index', 'show', 'store', 'update', 'destroy']);
    Route::resource('demandes.sapeurs', DemandeSapeurController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('organisations/{organisationId}/latest-demande', [DemandeController::class, 'latest'])->name('demandes.latest');

    Route::resource('references', ReferenceController::class)->only(['index', 'show', 'store']);
    Route::get('organisations/{organisationId}/reference', [ReferenceController::class, 'showByOrganisation'])->name('organisation.references.show');

    Route::post('fichiers/{fichier}', [FichierController::class, 'update'])->name('fichiers.update');
    Route::resource('fichiers', FichierController::class)->only(['index', 'show', 'store', 'destroy']);

    Route::resource('organisations', OrganisationController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::put('sapeurs/{sapeur}/traite', [SapeurController::class, 'traite'])->name('sapeurs.traite');
});
