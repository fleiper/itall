<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida o corpo da requisição POST /api/calcular.
 * A validação ocorre ANTES de chegar ao Controller.
 */
class CalcularRequest extends FormRequest
{
    /**
     * Qualquer requisição é autorizada (sem autenticação nesta aplicação).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação.
     */
    public function rules(): array
    {
        return [
            'expressao' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * Mensagens de erro em português.
     */
    public function messages(): array
    {
        return [
            'expressao.required' => 'O campo "expressao" é obrigatório.',
            'expressao.string'   => 'O campo "expressao" deve ser uma string.',
            'expressao.max'      => 'A expressão não pode exceder 500 caracteres.',
        ];
    }
}