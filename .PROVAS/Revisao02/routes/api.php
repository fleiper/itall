<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManutencaoController;
Route::apiResource('/manutencoes', ManutencaoController::class);