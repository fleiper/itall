<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $e)
    {
        if ($e instanceof NotFoundHttpException) {
            return response()->json([
                'erro' => 'Recurso não encontrado'
            ], 404);
        }

        if ($e instanceof ConflictHttpException) {
            return response()->json([
                'erro' => $e->getMessage()
            ], 409);
        }

        if ($e instanceof UnauthorizedHttpException) {
            return response()->json([
                'erro' => $e->getMessage()
            ], 401);
        }

        return response()->json([
            'erro' => 'Erro interno'
        ], 500);
    }
}