<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SensorDataController; // <-- Tambahkan ini

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rute ini akan memiliki prefix /api secara otomatis
// (contoh: http://localhost:8000/api/sensor)

// Rute untuk ESP32/OrangePi (insert data)
Route::post('/sensor', [SensorDataController::class, 'store']);

// Rute untuk dibaca oleh dashboard frontend (read data)
Route::get('/sensor/latest', [SensorDataController::class, 'latest']);


// Rute default (sudah ada)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});