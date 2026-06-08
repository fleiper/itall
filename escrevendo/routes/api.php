<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::post('signup', [AuthController::class, 'signup']);
Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::put('/me', [AuthController::class, 'myself']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('/tarefas', TaskController::class);
    Route::apiResource('/subtarefas', SubtaskController::class);
});
