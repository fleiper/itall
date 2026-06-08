<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\JWTGuard;

class AuthService
{

    public function resposta(string $token, User $user)
    {
        return [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => 3600,
        ];
    }
    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function signup(array $data): array
    {
        $user = User::create($data);
        return $user->only('id', 'nome', 'email');
    }
    public function login(array $credentials): array
    {
        if (!$token = $this->guard()->attempt($credentials)) {
            throw new Exception('invalido');
        }
        return $this->resposta($token, $this->guard()->user());
    }
    public function me(): User
    {
        return $this->guard()->user();
    }
    public function myself(array $data): array
    {
        $user = User::findOrFail($this->guard()->id());
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);
        return $user->only('id', 'nome', 'email');
    }
}
