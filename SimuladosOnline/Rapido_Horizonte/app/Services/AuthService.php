<?php

namespace App\Services;

use App\Models\User;
use Exception;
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
            'user'=>$user,
            'access_token'=>$token,
            'token_type'=>'bearer',
            'expires_in'=>3600
        ];
    }
    public function signup(array $data): array
    {
        $user = User::create($data);
        return $user->only('nome', 'email', 'equipe', 'id');
    }
    public function login(array $credentials): array
    {
        if(!$token = $this->guard()->attempt($credentials)){
            throw new Exception('invalido');
        }
        $user = $this->guard()->user();
        $user->api_token = $token;
        $user->save();
        return $this->resposta($token, $user);
    }
    public function logout(): void
    {
        $user = $this->guard()->user();
        if($user){
            $user->api_token = null;
            $user->save();
        }
        $this->guard()->logout();
    }
}
