<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

Route::get('/teste', function () {
    return response()->json([
        'ok' => true
    ]);
});

Route::post('/calculate', [CalculatorController::class, 'calculate']);