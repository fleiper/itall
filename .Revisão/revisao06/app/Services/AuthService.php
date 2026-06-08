<?php

namespace App\Services;

use Exception;
use Tymon\JWTAuth\JWTGuard;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService{

    public function resposta(string $token, User $user) :array{
        return[
            'users'=>$user,
            'access_token'=>$token,
            'token_type'=>'bearer',
            'expires_in'=>$this->guard()->factory()->getTTL()*60
        ];

    }
     public function guard() :JWTGuard{
        return auth()->guard('api');
    }
     public function signup(array $data) :array{
        $user = User::create($data);
        $token = $this->guard()->login($user);
        return $user->only('id', 'nome', 'email');        
    }
     public function login(array $credentials) :array{
        if(!$token =  $this->guard()->attempt($credentials)){
            throw new Exception('Unauthorized', 401);
        }
        return $this->resposta($token, $this->guard()->user());
    }
     public function me() :User{
        return $this->guard()->user();
    }
     public function myself(array $data) :array{
        $userId = User::findOrFail($this->guard()->id());
        if(isset($data['password'])){
            $data['password'] = Hash::make($data['password']);
        }
        $userId->update($data);

        return $userId->only('id', 'nome', 'email',);
        
    }
}