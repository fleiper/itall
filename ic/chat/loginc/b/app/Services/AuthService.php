<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class AuthService
{
    public function login(array $dados): array
    {
        $credenciais = [
            'email' => $dados['email'],
            'password' => $dados['senha']
        ];

        $token = Auth::attempt($credenciais);

        if (!$token) {
            throw new UnauthorizedHttpException(
                '',
                'Credenciais incorretas'
            );
        }

        return [
            'token' => $token,
            'type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ];
    }

    public function me()
    {
        return auth()->user();
    }
}