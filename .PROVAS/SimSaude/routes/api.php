<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\MedicoController;

Route::get('/profissionais/{id}/agendamentos', [MedicoController::class, 'Agendando']);
Route::apiResource('/profissionais', MedicoController::class);
Route::apiResource('/agendamentos', AgendaController::class);