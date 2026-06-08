<?php

use App\Http\Controllers\CalculadoraController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Calculadora Científica
|--------------------------------------------------------------------------
|
| POST /api/calcular  → avalia expressão, persiste e retorna resultado
| GET  /api/historico → retorna histórico completo de cálculos
|
*/

Route::post('/calcular',  [CalculadoraController::class, 'calcular']);
Route::get('/historico',  [CalculadoraController::class, 'historico']);