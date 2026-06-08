<?php   

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ColaController;
use App\Http\Controllers\OrdemController;

Route::apiResource('/colaboradores', ColaController::class);
Route::apiResource('/ordens', OrdemController::class);