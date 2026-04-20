<?php

use App\Http\Controllers\XmlController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect(config('app.frontend_url', ''));
});
Route::get('/gestionRtaJura/', function () {
    return redirect(config('app.frontend_url', ''));
});

// V1 API
Route::group(['prefix' => 'gestionRtaJura/interfaceXML', 'middleware' => ['auth.basic', 'throttle:xml']], function () {
    Route::post('transfert.php', [XmlController::class, 'store'])->name('xml.store');
});
