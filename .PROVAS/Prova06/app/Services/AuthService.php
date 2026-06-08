<?php

namespace App\Services;

use Exception;
use Tymon\JWTAuth\JWTGuard;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function resposta(string $token, User $user): array
    {
        return [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => 120
        ];
    }

    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function signup(array $data): array
    {
        $user = User::create($data);
        $token = $this->guard()->login($user);
        return $user->only(['id', 'nome', 'email']);
    }

    public function login(array $credentials): array
    {
        if (!$token = $this->guard()->attempt($credentials)) {
            throw new Exception('Credenciais inválidas', 401);
        }
        return $this->resposta($token, $this->guard()->user());
    }

    public function me(): User
    {
        return $this->guard()->user();
    }

    public function myself(array $data): array
    {
        $self = User::findOrFail($this->guard()->id());
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $self->update($data);
        return [
            'message' => 'Informações atualizadas com sucesso',
            'user' => $self->only(['id', 'nome', 'email'])
        ];
    }
}
