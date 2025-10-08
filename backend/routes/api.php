<?php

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
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::resource('references', ReferenceController::class)->only(['index', 'show', 'store']);

    Route::resource('demandes', DemandeController::class)->only(['index', 'show', 'store', 'update', 'destroy']);
    Route::resource('demandes.sapeurs', DemandeSapeurController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('sapeurs', SapeurController::class)->only(['index', 'store', 'update', 'destroy']);

    // TODO: à implémenter
    Route::resource('fichiers', FichierController::class)->only(['index', 'show', 'store', 'update', 'destroy']);

    // Admin routes
    Route::resource('organisations', OrganisationController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
});
