<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// V1 API
Route::group(['prefix' => 'gestionRtaJura', 'middleware' => [HttpLogger::class, DbSelector::class]], function () {
    // TODO:
});
