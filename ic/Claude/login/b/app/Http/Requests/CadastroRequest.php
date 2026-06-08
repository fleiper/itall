<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * CadastroRequest
 *
 * Centraliza a validação do endpoint POST /api/usuarios.
 * Se a validação falhar, o Handler retorna automaticamente 422.
 * O tratamento de 409 (email duplicado) fica no Handler via
 * QueryException, mantendo o Controller limpo.
 */
class CadastroRequest extends FormRequest
{
    /**
     * Qualquer requisição à API pode cadastrar usuário.
     * A autorização por perfil não está no escopo deste sistema.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação para o cadastro.
     *
     * - nome  : obrigatório, string, máx 255
     * - email : obrigatório, formato válido, máx 255, único na tabela usuarios
     * - senha : obrigatório, string, mínimo 6 caracteres
     */
    public function rules(): array
    {
        return [
            'nome'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:usuarios,email'],
            'senha' => ['required', 'string', 'min:6'],
        ];
    }

    /**
     * Mensagens de erro em português para feedback claro ao usuário.
     */
    public function messages(): array
    {
        return [
            'nome.required'   => 'O campo nome é obrigatório.',
            'nome.string'     => 'O campo nome deve ser um texto.',
            'nome.max'        => 'O nome deve ter no máximo 255 caracteres.',

            'email.required'  => 'O campo email é obrigatório.',
            'email.email'     => 'Informe um endereço de e-mail válido.',
            'email.max'       => 'O email deve ter no máximo 255 caracteres.',
            'email.unique'    => 'Este email já está cadastrado.',

            'senha.required'  => 'O campo senha é obrigatório.',
            'senha.string'    => 'A senha deve ser um texto.',
            'senha.min'       => 'A senha deve ter pelo menos 6 caracteres.',
        ];
    }
}