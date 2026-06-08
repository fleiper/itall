<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrdemController;
use App\Http\Controllers\ColaController;

Route::apiResource('/ordens', OrdemController::class); 
Route::apiResource('/colaboradores', ColaController::class);
