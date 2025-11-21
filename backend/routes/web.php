<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect(config('app.frontend_url', ''));
});
Route::get('/gestionRtaJura/', function () {
    return redirect(config('app.frontend_url', ''));
});

// V1 API
Route::group(['prefix' => 'gestionRtaJura/interfaceXML', 'middleware' => ['auth.basic']], function () {
    Route::post('transfert.php', [App\Http\Controllers\XmlController::class, 'store'])->name('xml.store');
});
