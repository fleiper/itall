<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsuarioController extends Controller
{
    /**
     * POST /api/usuarios
     * Cadastra um novo usuário com senha em hash bcrypt.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nome'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'senha' => 'required|string|min:6',
        ], [
            'nome.required'  => 'O campo nome é obrigatório.',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email'    => 'Informe um e-mail válido.',
            'email.unique'   => 'Este e-mail já está cadastrado.',
            'senha.required' => 'O campo senha é obrigatório.',
            'senha.min'      => 'A senha deve ter no mínimo 6 caracteres.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'sucesso' => false,
                'erros'   => $validator->errors(),
            ], 422);
        }

        $usuario = User::create([
            'nome'       => $request->nome,
            'email'      => $request->email,
            'senha_hash' => Hash::make($request->senha),   // bcrypt
        ]);

        return response()->json([
            'sucesso'  => true,
            'mensagem' => 'Usuário cadastrado com sucesso.',
            'usuario'  => [
                'id'    => $usuario->id,
                'nome'  => $usuario->nome,
                'email' => $usuario->email,
            ],
        ], 201);
    }
}
