<?php

use App\Http\Controllers\FichierController;
use App\Http\Controllers\OrganisationController;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'v2'], function () {//}, 'middleware' => [HttpLogger::class, 'auth:sanctum']], function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::resource('organisations', OrganisationController::class);
    Route::resource('fichiers', FichierController::class);
});
