<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\ProdutoController;

Route::prefix('Brasil_moduloB')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    });
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/produtos/{gtin}.json', [ProdutoController::class, 'FindProdutoById']);
    Route::get('/produtos.json', [ProdutoController::class, 'filtro']);

    Route::middleware('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index']);


        Route::get('/empresas/create', function () {
            return view('dashboard.empresas.create');
        });
             Route::get('/empresas/edit', function ($id) {
            return view('dashboard.empresas.edit', compact('id'));
        });
             Route::get('/produtos/create', function () {
            return view('dashboard.produtos.create');
        });

        Route::get('/empresas', [EmpresaController::class, 'listarAtivo']);
        Route::get('/empresas/desativados', [EmpresaController::class, 'listarDesativados']);
        Route::post('/empresas', [EmpresaController::class, 'createEmpresa']);
        Route::get('/empresas/{id}', [EmpresaController::class, 'FindById']);
        Route::put('/empresas/{id}', [EmpresaController::class, 'updateEmpresa']);
        Route::patch('/desativar_empresa/{id}', [EmpresaController::class, 'desativarEmpresa']);


        Route::get('/produtos', [ProdutoController::class, 'listarAtivo']);
        Route::get('/produtos/desativados', [ProdutoController::class, 'listarDesativados']);
        Route::post('/produtos', [ProdutoController::class, 'createProduto']);
        Route::patch('/produtos/{id}/ocultar', [ProdutoController::class, 'ocultarProduto']);
        Route::delete('/produtos/{id}/deletar', [ProdutoController::class, 'deletarProdutoOculto']);
        Route::post('/produtos/bulks', [ProdutoController::class, 'bulks']);
    });
});
