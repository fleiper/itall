<?php

use App\Http\Controllers\AtendiController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/me', [AuthController::class, 'myself']);
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::apiResource('/atendimentos', AtendiController::class);
});
