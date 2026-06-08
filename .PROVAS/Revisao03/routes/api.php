<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ColaController;
use App\Http\Controllers\OrdemController;

Route::apiResource('/ordens', OrdemController::class);
Route::apiResource('/colaboradores', ColaController::class);