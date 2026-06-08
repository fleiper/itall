<?php

use App\Http\Controllers\CalculatorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Calculadora Científica
|--------------------------------------------------------------------------
| Endpoint principal: POST /api/calculate
| Endpoint quadrática: POST /api/quadratic
*/

Route::post('/calculate', [CalculatorController::class, 'calculate']);
Route::post('/quadratic', [CalculatorController::class, 'quadratic']);