<?php

namespace App\Http\Controllers;

use App\Http\Requests\CadastroRequest;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;

/**
 * UsuarioController
 *
 * Responsabilidade única: receber a requisição HTTP e devolver
 * a resposta JSON. Toda lógica de negócio está no UsuarioService.
 *
 * Endpoint coberto:
 *  - POST /api/usuarios → cadastrar()
 */
class UsuarioController extends Controller
{
    public function __construct(
        private readonly UsuarioService $usuarioService
    ) {}

    /**
     * POST /api/usuarios
     *
     * Cadastra um novo usuário.
     * A validação é feita automaticamente pelo CadastroRequest
     * antes de este método ser invocado.
     *
     * @return JsonResponse 201 com dados do usuário (sem senha_hash)
     */
    public function cadastrar(CadastroRequest $request): JsonResponse
    {
        $usuario = $this->usuarioService->cadastrar($request->validated());

        return response()->json([
            'mensagem' => 'Usuário cadastrado com sucesso.',
            'usuario'  => [
                'id'        => $usuario->id,
                'nome'      => $usuario->nome,
                'email'     => $usuario->email,
                'criado_em' => $usuario->created_at->toISOString(),
            ],
        ], 201);
    }
}