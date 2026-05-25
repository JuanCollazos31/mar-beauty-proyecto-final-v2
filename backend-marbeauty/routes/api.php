<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\PagoController;

Route::apiResource('clientes', ClienteController::class);
Route::apiResource('servicios', ServicioController::class);
Route::apiResource('citas', CitaController::class);
Route::apiResource('pagos', PagoController::class);
Route::post('/citas/{id}/pagar', [CitaController::class, 'pagar']);