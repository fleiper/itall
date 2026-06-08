<?php

namespace App\Http\FormRequest\Subtask;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => 'sometimes|string',
            'status' => 'sometimes|in:pendente,concluida',
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Status inválido (pendente ou concluida)',
        ];
    }
}
