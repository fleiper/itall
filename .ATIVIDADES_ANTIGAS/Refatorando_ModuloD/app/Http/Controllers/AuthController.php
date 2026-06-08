<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\SignupRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function signup(SignupRequest $request): JsonResponse
    {
        $result = $this->authService->signup($request->validated());

        return response()->json([
            'message' => 'Usuário cadastrado com sucesso.',
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
            'type' => $result['type'],
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());

        return response()->json([
            'message' => 'Login realizado com sucesso.',
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
            'type' => $result['type'],
        ], 200);
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'message' => 'Logout realizado com sucesso.',
        ], 200);
    }

    public function refresh(): JsonResponse
    {
        $result = $this->authService->refresh();

        return response()->json([
            'message' => 'Token atualizado com sucesso.',
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
            'type' => $result['type'],
        ], 200);
    }

    public function me(): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($this->authService->me()),
        ], 200);
    }
}