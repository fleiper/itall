
<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::post('/usuarios',[UsuarioController::class,'store']);
Route::post('/auth/login',[AuthController::class,'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/auth/me',[AuthController::class,'me']);

    Route::apiResource('projetos', ProjetoController::class);
    Route::apiResource('tarefas', TarefaContoller::class);
    Route::apiResource('subtarefas', SubtarefaController::class);
});