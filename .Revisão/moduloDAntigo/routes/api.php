<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);
Route::post('/signup', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| PROTECTED (JWT)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {

    // AUTH
    Route::get('/logout', [AuthController::class, 'logout']);

    // TASKS
    Route::post('/add_tarefa', [TaskController::class, 'store']);
    Route::put('/altera_tarefa/{id}', [TaskController::class, 'update']);
    Route::delete('/delete_tarefa/{id}', [TaskController::class, 'destroy']);

    Route::get('/lista_tarefas', [TaskController::class, 'index']);
    Route::get('/lista_tarefa/{id}', [TaskController::class, 'show']);

    // SUBTASKS
    Route::post('/add_subtarefa', [SubtaskController::class, 'store']);
    Route::put('/altera_subtarefa/{id}', [SubtaskController::class, 'update']);
    Route::delete('/delete_subtarefa/{id}', [SubtaskController::class, 'destroy']);

    Route::get('/lista_subtarefa/{id}', [SubtaskController::class, 'show']);

    // FILTROS
    Route::get('/tarefas_equipe/{team}', [TaskController::class, 'byTeam']);
    Route::get('/tarefas_resp/{id}', [TaskController::class, 'byUser']);
});