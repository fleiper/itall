<?php

use App\Http\Controllers\LivroController;
use App\Http\Controllers\BibliotecaController;

use Illuminate\Support\Facades\Route;

Route::get('/bibliotecarios/{id}/emprestimos', [LivroController::class, 'tudo']);
Route::apiResource('/bibliotecarios', BibliotecaController::class);
Route::apiResource('/emprestimos', LivroController::class);