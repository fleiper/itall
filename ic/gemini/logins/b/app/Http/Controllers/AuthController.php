<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registrar(RegisterRequest $request)
    {
        $user = User::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'senha_hash' => Hash::make($request->senha), // bcrypt nativo
        ]);

        return response()->json([
            'message' => 'Usuário cadastrado com sucesso!',
            'user' => [
                'id' => $user->id,
                'nome' => $user->nome,
                'email' => $user->email
            ]
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        // Customização de credenciais por conta do campo customizado 'senha_hash'
        $credentials = [
            'email' => $request->email,
            'password' => $request->senha
        ];

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'E-mail ou senha incorretos.'], 401);
        }

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }
}