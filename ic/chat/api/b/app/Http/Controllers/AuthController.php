<?php

// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuarios',
            'senha' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $usuario = Usuario::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'senha' => Hash::make($request->senha),
        ]);

        $token = auth('api')->login($usuario);
        return response()->json(compact('usuario', 'token'), 201);
    }

    public function login(Request $request)
    {
        $credenciais = $request->only('email', 'senha');
        
        // Ajustando para buscar pelo campo personalizado 'senha'
        $usuario = Usuario::where('email', $credenciais['email'])->first();

        if (!$usuario || !Hash::check($credenciais['senha'], $usuario->senha)) {
            return response()->json(['error' => 'Credenciais inválidas'], 401);
        }

        $token = auth('api')->login($usuario);
        return response()->json(compact('token'));
    }

    public function me()
    {
        return response()->json(auth('api')->user());
    }
}