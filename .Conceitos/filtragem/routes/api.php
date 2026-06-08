<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubtarefaController;
use App\Http\Controllers\TarefaController;
use Illuminate\Support\Facades\Route;

Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function (){
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('me', [AuthController::class, 'myself']);
    Route::apiResource('/tarefas', TarefaController::class);
    Route::apiResource('/subtarefas', SubtarefaController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
});