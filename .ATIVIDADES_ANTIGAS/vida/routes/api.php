<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrdemDeManutencaoController;

//rota para index,create,update e delete (apenas back-end)
Route::apiResource('/Manutencoes', OrdemDeManutencaoController::class);