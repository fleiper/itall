<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\SignupRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function signup(SignupRequest $request): JsonResponse
    {
        $user = $this->authService->signup($request->validated());

        return response()->json([
            'message' => 'Usuário criado com sucesso',
            'data' => new UserResource($user),
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());

        return response()->json([
            'message' => 'Login realizado com sucesso',
            'data' => new AuthResource((object) $result),
        ], 200);
    }

    public function me(): JsonResponse
    {
        $user = $this->authService->me();

        return response()->json([
            'message' => 'Usuário autenticado',
            'data' => new UserResource($user),
        ], 200);
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'message' => 'Logout realizado com sucesso',
        ], 200);
    }

    public function refresh(): JsonResponse
    {
        $result = $this->authService->refresh();

        return response()->json([
            'message' => 'Token atualizado com sucesso',
            'data' => new AuthResource((object) $result),
        ], 200);
    }
}