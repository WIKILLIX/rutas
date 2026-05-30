<?php

use App\Http\Controllers\RutaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/api/calcular-ruta', [RutaController::class, 'calcularRutas']);
Route::get('/api/historial', [RutaController::class, 'historial']);
