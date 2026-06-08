<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ColaController;
use App\Http\Controllers\OrdemController;

Route::get('/colaboradores/{id}/ordens', [OrdemController::class, 'ati']);
Route::apiResource('/ordens', OrdemController::class);
Route::apiResource('/colaboradores', ColaController::class);