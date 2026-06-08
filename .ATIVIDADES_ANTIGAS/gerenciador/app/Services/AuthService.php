<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class AuthService
{
    public function signup(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'username' => $data['username'],
            'password' => $data['password'],
            'role' => $data['role'],
            'team' => $data['team'],
        ]);
    }

    public function login(array $credentials): array
    {
        if (!$token = Auth::guard('api')->attempt($credentials)) {
            throw new UnauthorizedHttpException('jwt-auth', 'Credenciais inválidas');
        }

        return [
            'access_token' => $token,
            'token_type' => 'bearer',
        ];
    }

    public function me(): User
    {
        return Auth::guard('api')->user();
    }

    public function logout(): void
    {
        JWTAuth::parseToken()->invalidate();
    }

    public function refresh(): array
    {
        $newToken = JWTAuth::parseToken()->refresh();

        return [
            'access_token' => $newToken,
            'token_type' => 'bearer',
        ];
    }
}