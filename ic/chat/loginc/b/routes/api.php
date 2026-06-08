<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;

Route::post('/usuarios', [
    UsuarioController::class,
    'store'
]);

Route::post('/auth/login', [
    AuthController::class,
    'login'
]);

Route::middleware('auth:api')->group(function () {

    Route::get('/auth/me', [
        AuthController::class,
        'me'
    ]);

});