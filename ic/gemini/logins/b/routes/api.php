<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// POST /api/usuarios -> cadastrar usuário
Route::post('/usuarios', [AuthController::class, 'registrar']);

// POST /api/auth/login -> autenticar e retornar token JWT
Route::post('/auth/login', [AuthController::class, 'login']);