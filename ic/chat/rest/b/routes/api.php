<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjetoController;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\SubtarefaController;

// Rotas Públicas
Route::post('/usuarios', [UsuarioController::class, 'store']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Rotas Protegidas por Contexto JWT
Route::middleware('auth:api')->group(function () {
    
    // Auth Me
    Route::get('/auth/me', [AuthController::class, 'me']);

    // CRUD Projetos
    Route::post('/projetos', [ProjetoController::class, 'store']);
    Route::get('/projetos', [ProjetoController::class, 'index']);
    Route::get('/projetos/{id}', [ProjetoController::class, 'show']);
    Route::put('/projetos/{id}', [ProjetoController::class, 'update']);
    Route::delete('/projetos/{id}', [ProjetoController::class, 'destroy']);

    // CRUD Tarefas
    Route::post('/tarefas', [TarefaController::class, 'store']);
    Route::get('/tarefas', [TarefaController::class, 'index']);
    Route::get('/tarefas/{id}', [TarefaController::class, 'show']);
    Route::put('/tarefas/{id}', [TarefaController::class, 'update']);
    Route::delete('/tarefas/{id}', [TarefaController::class, 'destroy']);

    // CRUD Subtarefas
    Route::post('/subtarefas', [SubtarefaController::class, 'store']);
    Route::get('/subtarefas/{id}', [SubtarefaController::class, 'show']);
    Route::put('/subtarefas/{id}', [SubtarefaController::class, 'update']);
    Route::delete('/subtarefas/{id}', [SubtarefaController::class, 'destroy']);
});