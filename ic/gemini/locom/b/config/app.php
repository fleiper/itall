<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        
        // Trata erro 401 de Rotas Protegidas (Token ausente, inválido ou expirado)
        $exceptions->render(function (AuthenticationException $e) {
            return response()->json([
                'error' => 'Token ausente ou inválido'
            ], 401);
        });

        // Trata erro 404 global da API
        $exceptions->render(function (NotFoundHttpException $e) {
            return response()->json([
                'error' => 'Recurso não encontrado'
            ], 404);
        });
        
    })->create();