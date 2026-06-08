<?php

namespace App\Services;

use App\Models\Blacklist;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Tymon\JWTAuth\JWTGuard;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function responda(string $token, User $user)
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
        return $user->only('id', 'nome', 'email', 'equipe');
    }
    public function login(array $credentials): array
    {
        if (!$token = $this->guard()->attempt($credentials)) {
            throw new Exception('invalido');
        }
        return $this->responda($token, $this->guard()->user());
    }
    public function me()
    {
        return $this->guard()->user();
    }
    public function myself(array $data)
    {
        $myself = User::findOrFail($this->guard()->id());
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $myself->update($data);
        return $myself->only('id', 'nome', 'email');
    }
    //regra de serviço para dar logout e criar informações em uma tabela mostrando não estar mais disponivel certo token
    public function logout(): array
    {
        $token = request()->bearerToken();
        Blacklist::create([
            'token_hash' => hash('sha256', $token),
            'revogado_em' => now()
        ]);
        return [
            'message' => 'Sessão encerrada com sucesso'
        ];
    }
}
