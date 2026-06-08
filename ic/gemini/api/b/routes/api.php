<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjetoController;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\SubtarefaController;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:api')->group(function(){

    Route::apiResource('projetos',ProjetoController::class);

    Route::apiResource('tarefas',TarefaController::class);

    Route::apiResource('subtarefas',SubtarefaController::class);

});