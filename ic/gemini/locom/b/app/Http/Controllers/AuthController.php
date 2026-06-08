<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $token = $this->authService->autenticar($request->validated());

        if (!$token) {
            return response()->json(['error' => 'Credenciais incorretas'], 401);
        }

        return response()->json([
            'token' => $token
        ], 200);
    }

    public function me(): JsonResponse
    {
        $usuario = $this->authService->obterUsuarioAutenticado();
        
        if (!$usuario) {
            return response()->json(['error' => 'Recurso não encontrado'], 404);
        }

        return response()->json($usuario, 200);
    }
}