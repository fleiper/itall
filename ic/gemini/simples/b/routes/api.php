<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

// Rota configurada para receber a expressão via POST
Route::post('/calculate', [CalculatorController::class, 'calculate']);