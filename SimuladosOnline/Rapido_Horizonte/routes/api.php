<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\ViagemController;
use Illuminate\Support\Facades\Route;

Route::post('signup', [AuthController::class, 'signup']);
Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {
    Route::get('logout', [AuthController::class, 'logout']);
    Route::post('add_viagem', [ViagemController::class, 'store']);
    Route::put('altera_viagem/{id}', [ViagemController::class, 'update']);
    Route::delete('delete_viagem/{id}', [ViagemController::class, 'destroy']);
    Route::post('add_entrega', [EntregaController::class, 'store']);
    Route::put('altera_entrega/{id}', [EntregaController::class, 'update']);
    Route::delete('delete_entrega/{id}', [EntregaController::class, 'destroy']);
    Route::get('lista_viagens', [ViagemController::class, 'index']);
    Route::get('lista_viagens/{id}', [ViagemController::class, 'show']);
    Route::get('viagens_frota/{nome_frota}', [ViagemController::class, 'novidade']);
    Route::get('viagens_motorista/{id_user}', [ViagemController::class, 'dois']);

    //extras de teste
    Route::apiResource('/viagens', ViagemController::class);
    Route::apiResource('/entregas', EntregaController::class);
});
