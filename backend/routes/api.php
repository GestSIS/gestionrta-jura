<?php

use App\Http\Controllers\FichierController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'v2', 'middleware' => ['auth:sanctum']], function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::resource('fichiers', FichierController::class);

    // Admin routes
    Route::resource('organisations', OrganisationController::class);
    Route::resource('users', UserController::class);
});
