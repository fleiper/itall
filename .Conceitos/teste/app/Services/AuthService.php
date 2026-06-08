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
    public function resposta(string $token, User $user)
    {
        return [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => 3600,
        ];
    }
    public function signup(array $data): array
    {
        $user = User::create($data);
        return $user->only('id', 'nome', 'equipe', 'email');
    }
    public function login(array $credentials): array
    {
        if (!$token = $this->guard()->attempt($credentials)) {
            throw new Exception('Invalido');
        }


        $user = $this->guard()->user();
        /** @var User $user */

        $user->api_token = $token;
        $user->save();
        return $this->resposta($token, $this->guard()->user());
    }
    public function me(): User
    {
        return $this->guard()->user();
    }
    public function myself(array $data): array
    {
        $user = User::findOrFail($this->guard()->user());
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);
        /** @var User $user */

        return $user->only('id', 'nome', 'equipe', 'email');
    }
    public function logout(): void
    {
        $user = User::findOrFail($this->guard()->user());
        if ($user) {
            /** @var User $user */

            $user->api_token = null;
            $user->save();
        }
        $this->guard()->logout();
    }
}
