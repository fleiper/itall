<?php

namespace App\Services;

use App\Models\Blacklist;
use Exception;
use Tymon\JWTAuth\JWTGuard;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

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
            'expires_in' => 3600
        ];
    }

    public function signup(array $data): array
    {
        $user = User::create($data);
        $token = $this->guard()->login($user);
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
        $myself = User::findOrFail($this->guard()->id());
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $myself->update($data);
        return $myself->only('id', 'nome', 'email');
    }
    public function logout(): array
    {
        $token = request()->bearerToken();

        Blacklist::create([
            'token_hash' => hash('sha256', $token),
            'expirado_em' => now()
        ]);
        return [
            'message' => 'Sessão encerrada'
        ];
    }
}
