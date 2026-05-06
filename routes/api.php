<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Jalur khusus untuk NodeMCU
Route::post('/sensor/update', [ApiController::class, 'updateSensor']);
Route::get('/device/status', [ApiController::class, 'checkStatus']);
// Cukup gunakan yang ini
Route::get('/web/data', [ApiController::class, 'getWebData']);
// Rute untuk menerima klik dari Web
Route::post('/web/set-mode', [ApiController::class, 'setMode']);
Route::post('/web/set-pump', [ApiController::class, 'setPump']);
