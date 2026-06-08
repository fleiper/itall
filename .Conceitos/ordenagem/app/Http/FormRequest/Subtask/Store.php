<?php

namespace App\Http\FormRequest\Subtask;

use Illuminate\Foundation\Http\FormRequest;

class Store extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tarefa_id' => 'required|exists:tarefas,id',
            'descricao' => 'required|string',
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
