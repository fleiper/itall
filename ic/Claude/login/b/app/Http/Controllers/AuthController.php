<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;

/**
 * AuthController
 *
 * Responsabilidade única: receber requisições de autenticação
 * e retornar respostas HTTP. A lógica está no UsuarioService.
 *
 * Endpoints cobertos:
 *  - POST /api/auth/login → login()
 *  - GET  /api/auth/me    → me()   [protegido por JWT]
 */
class AuthController extends Controller
{
    public function __construct(
        private readonly UsuarioService $usuarioService
    ) {}

    /**
     * POST /api/auth/login
     *
     * Autentica o usuário com email e senha.
     * Retorna token JWT em caso de sucesso.
     *
     * @return JsonResponse 200 com token JWT | 401 se credenciais inválidas
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $token = $this->usuarioService->autenticar($request->validated());

        if ($token === null) {
            return response()->json([
                'mensagem' => 'Credenciais inválidas.',
            ], 401);
        }

        return response()->json([
            'token'      => $token,
            'tipo'       => 'Bearer',
            'expira_em'  => config('jwt.ttl') . ' minutos',
        ], 200);
    }

    /**
     * GET /api/auth/me
     *
     * Retorna os dados do usuário autenticado via JWT.
     * Rota protegida pelo middleware auth:api.
     * Sem token válido → 401 (tratado pelo Handler).
     *
     * @return JsonResponse 200 com dados do usuário (sem senha_hash)
     */
    public function me(): JsonResponse
    {
        $usuario = $this->usuarioService->usuarioAutenticado();

        return response()->json([
            'usuario' => [
                'id'        => $usuario->id,
                'nome'      => $usuario->nome,
                'email'     => $usuario->email,
                'criado_em' => $usuario->created_at->toISOString(),
            ],
        ], 200);
    }
}