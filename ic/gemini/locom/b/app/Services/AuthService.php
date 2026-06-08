<?php

namespace App\Services;

use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function autenticar(array $credenciais): ?string
    {
        // Traduz o campo 'senha' vindo da request para 'password' exigido pelo guard do Laravel
        $authCredentials = [
            'email' => $credenciais['email'],
            'password' => $credenciais['senha']
        ];

        if (!$token = auth('api')->attempt($authCredentials)) {
            return null;
        }

        return $token;
    }

    public function obterUsuarioAutenticado()
    {
        return auth('api')->user();
    }
}