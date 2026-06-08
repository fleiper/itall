<?php

namespace App\Http\FormRequest\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\Status;
use App\Enums\Prioridade;

class Update extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['sometimes', 'required', 'string', 'max:255'],
            'descricao' => ['sometimes', 'nullable', 'string'],
            'prazo' => ['sometimes', 'nullable', 'date'],

            'prioridade' => ['sometimes', new Enum(Prioridade::class)],

            'status' => ['sometimes', new Enum(Status::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'O título é obrigatório',

            'prioridade.enum' => 'Prioridade inválida (baixa, media, alta)',

            'status.enum' => 'Status inválido (pendente, em_andamento, concluida)',
        ];
    }
}