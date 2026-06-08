<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
       public function register(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'cargo' => $data['cargo'],
        ]);
    }

    public function login(array $data)
    {
        $credentials = [
            'username' => $data['username'],
            'password' => $data['password']
        ];

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            throw new \Exception('Login inválido');
        }

        return $token;
    }
}