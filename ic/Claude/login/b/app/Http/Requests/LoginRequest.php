<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * LoginRequest
 *
 * Centraliza a validação do endpoint POST /api/auth/login.
 * Valida apenas formato/presença — a conferência de credenciais
 * fica no UsuarioService (separação de responsabilidades).
 */
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação para o login.
     *
     * - email : obrigatório, formato válido
     * - senha : obrigatório, string
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'senha' => ['required', 'string'],
        ];
    }

    /**
     * Mensagens de erro em português.
     */
    public function messages(): array
    {
        return [
            'email.required' => 'O campo email é obrigatório.',
            'email.email'    => 'Informe um endereço de e-mail válido.',
            'senha.required' => 'O campo senha é obrigatório.',
            'senha.string'   => 'A senha deve ser um texto.',
        ];
    }
}