<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    /**
     * POST /api/auth/login
     * Autentica o usuário e retorna um token JWT.
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'senha' => 'required|string',
        ], [
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email'    => 'Informe um e-mail válido.',
            'senha.required' => 'O campo senha é obrigatório.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'sucesso' => false,
                'erros'   => $validator->errors(),
            ], 422);
        }

        // Credenciais passadas ao guard JWT.
        // "password" mapeia para getAuthPassword() → senha_hash.
        $credenciais = [
            'email'    => $request->email,
            'password' => $request->senha,
        ];

        try {
            if (! $token = JWTAuth::attempt($credenciais)) {
                return response()->json([
                    'sucesso'  => false,
                    'mensagem' => 'E-mail ou senha incorretos.',
                ], 401);
            }
        } catch (JWTException $e) {
            return response()->json([
                'sucesso'  => false,
                'mensagem' => 'Não foi possível gerar o token. Tente novamente.',
            ], 500);
        }

        $usuario = auth()->user();

        return response()->json([
            'sucesso'      => true,
            'token'        => $token,
            'tipo'         => 'Bearer',
            'expira_em'    => config('jwt.ttl') * 60, // segundos
            'usuario'      => [
                'id'    => $usuario->id,
                'nome'  => $usuario->nome,
                'email' => $usuario->email,
            ],
        ]);
    }

    /**
     * POST /api/auth/logout  (opcional)
     * Invalida o token JWT atual.
     */
    public function logout(): JsonResponse
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (JWTException) {
            // token já expirado – ignoramos
        }

        return response()->json([
            'sucesso'  => true,
            'mensagem' => 'Logout realizado com sucesso.',
        ]);
    }

    /**
     * GET /api/auth/me  (opcional)
     * Retorna os dados do usuário autenticado.
     */
    public function me(): JsonResponse
    {
        $usuario = auth()->user();

        return response()->json([
            'sucesso' => true,
            'usuario' => [
                'id'    => $usuario->id,
                'nome'  => $usuario->nome,
                'email' => $usuario->email,
            ],
        ]);
    }
}
