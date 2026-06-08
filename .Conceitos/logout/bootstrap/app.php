<?php
use App\Http\Middleware\CheckBlacklist;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    //configuração para ler a middleare criada
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prependToGroup('api', CheckBlacklist::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();