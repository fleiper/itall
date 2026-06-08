<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TarefasController;
use App\Http\Controllers\ProjetosController;
use App\Http\Controllers\SubtarefasController;

Route::resource('tarefas', TarefasController::class);
Route::resource('projetos', ProjetosController::class);
Route::resource('subtarefas', SubtarefasController::class);
