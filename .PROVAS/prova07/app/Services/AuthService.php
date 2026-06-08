<?php

namespace App\Services;

use Exception;
use Tymon\JWTAuth\JWTGuard;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function resposta(string $token, User $user): array {
        return[
            'user'=>$user,
            'access_token'=>$token,
            'token_type'=> 'bearer',
            'expires_in'=> 3600
        ];
    }

    public function guard(): JWTGuard {
        return auth()->guard('api');
    }
    public function signup(array $data): array {
        $user = User::create($data);
        return $user->only('id','nome','email');
    }

    public function login(array $credentials): array {
        if(!$token = $this->guard()->attempt($credentials)){
            throw new Exception('Erro');
        }
        return $this->resposta($token, $this->guard()->user());
    }

    public function me(): User {
        return $this->guard()->user();
    }

    public function myself(array $data): array {
        $me = User::findOrFail($this->guard()->id());
        if(isset($data['password'])){
            $data['password'] = Hash::make($data['password']);
        }
        
        $me->update($data);
        return $me->only('id', 'nome', 'email');
    }
}
