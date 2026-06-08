<?php

namespace App\Http\FormRequest\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\Status;
use App\Enums\Prioridade;

class Store extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'prazo' => ['nullable', 'date'],

            'prioridade' => ['nullable', new Enum(Prioridade::class)],

            'status' => ['nullable', new Enum(Status::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'O título é obrigatório',
            'titulo.string' => 'O título deve ser um texto',

            'prazo.date' => 'O prazo deve ser uma data válida',

            'prioridade.enum' => 'Prioridade inválida (baixa, media, alta)',

            'status.enum' => 'Status inválido (pendente, em_andamento, concluida)',
        ];
    }
}