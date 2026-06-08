<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

/**
 * UsuarioService
 *
 * Camada de regras de negócio para cadastro e autenticação.
 * O Controller não contém lógica — apenas delega para este Service.
 */
class UsuarioService
{
    /**
     * Cadastra um novo usuário no sistema.
     *
     * Responsabilidades:
     *  - Hash da senha via bcrypt (Hash::make)
     *  - Persistência via Eloquent
     *
     * @param  array{nome: string, email: string, senha: string}  $dados
     * @return Usuario
     */
    public function cadastrar(array $dados): Usuario
    {
        $usuario = Usuario::create([
            'nome'       => $dados['nome'],
            'email'      => $dados['email'],
            'senha_hash' => Hash::make($dados['senha']),
        ]);

        return $usuario;
    }

    /**
     * Autentica um usuário e retorna o token JWT.
     *
     * Retorna null se as credenciais forem inválidas.
     *
     * @param  array{email: string, senha: string}  $credenciais
     * @return string|null  Token JWT ou null em caso de falha
     */
    public function autenticar(array $credenciais): ?string
    {
        // O guard JWT espera o campo 'password' para comparar com getAuthPassword().
        // Mapeamos 'senha' → 'password' internamente aqui.
        $payload = [
            'email'    => $credenciais['email'],
            'password' => $credenciais['senha'],
        ];

        try {
            $token = auth('api')->attempt($payload);
        } catch (JWTException) {
            return null;
        }

        return $token ?: null;
    }

    /**
     * Retorna os dados do usuário autenticado via JWT.
     *
     * @return Usuario
     */
    public function usuarioAutenticado(): Usuario
    {
        /** @var Usuario */
        return auth('api')->user();
    }
}