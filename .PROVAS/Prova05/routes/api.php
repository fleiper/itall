<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BibioController;
use App\Http\Controllers\LivroController;

Route::get('/bibliotecarios/{id}/emprestimos', [LivroController::class, 'tudo']);
Route::apiResource('/bibliotecarios', BibioController::class);
Route::apiResource('/emprestimos', LivroController::class);