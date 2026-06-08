<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Todos os endpoints da API REST do sistema de autenticação.
|
| Rotas implementadas (exatamente as especificadas):
|   POST  /api/usuarios    → cadastrar novo usuário
|   POST  /api/auth/login  → autenticar e retornar token JWT
|   GET   /api/auth/me     → retornar dados do usuário autenticado
|                            (protegida por middleware auth:api / JWT)
|
*/

// ── Cadastro ────────────────────────────────────────────────────
// Pública: qualquer cliente pode criar uma conta.
Route::post('/usuarios', [UsuarioController::class, 'cadastrar']);

// ── Autenticação ────────────────────────────────────────────────
Route::prefix('auth')->group(function () {

    // Pública: recebe email + senha, devolve token JWT.
    Route::post('/login', [AuthController::class, 'login']);

    // Protegida: exige token JWT válido no header Authorization.
    // Sem token ou com token inválido → 401 (tratado pelo Handler).
    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
    });
});