<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\JWTGuard;

class AuthService
{

    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function resposta(string $token, User $users)
    {
        return [
            'users' => $users,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => 3600
        ];
    }
    public function signup(array $data): array
    {
        $user = User::create($data);
        return $user->only('id', 'nome', 'email', 'equipe');
    }
    public function login(array $credentials): array
    {
        if (!$token = $this->guard()->attempt($credentials)) {
            throw new Exception('Invalidado');
        }
        $user = $this->guard()->user();
        $user->api_token = $token;
        $user->save();
        return $this->resposta($token, $this->guard()->user());
    }
    public function me()
    {
        return $this->guard()->user();
    }
    public function myself(array $data)
    {
        $user = User::findOrFail($this->guard()->id());
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);
        return $user->only('id', 'email', 'equipe', 'nome');
    }
    public function logout(): void
    {
        $user = $this->guard()->user();
        if ($user) {
            $user->api_token = null;
            $user->save();
        }
        $this->guard()->logout();
    }
}
