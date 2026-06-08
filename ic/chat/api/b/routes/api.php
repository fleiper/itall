<?php

// routes/api.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjetoController;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\SubtarefaController;

// Rotas Públicas
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Rotas Protegidas por JWT (através do driver definido no auth.php)
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    
    // CRUD Projetos
    Route::apiResource('projetos', ProjetoController::class);
    
    // CRUD Tarefas
    Route::post('tarefas', [TarefaController::class, 'store']);
    Route::put('tarefas/{id}', [TarefaController::class, 'update']);
    Route::delete('tarefas/{id}', [TarefaController::class, 'destroy']);

    // CRUD Subtarefas
    Route::post('subtarefas', [SubtarefaController::class, 'store']);
    Route::put('subtarefas/{id}', [SubtarefaController::class, 'update']);
    Route::delete('subtarefas/{id}', [SubtarefaController::class, 'destroy']);
});