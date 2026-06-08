<?php

namespace App\Http\FormRequest\Tarefa;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class Update extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'titulo' => 'sometimes|required|string',
            'descricao' => 'sometimes|nullable|string',
            'prazo' => 'sometimes|nullable|date',
            'prioridade' => ['sometimes', new Enum(Prioridade::class)],
            'status' => ['sometimes', new Enum(Status::class)],
        ];
    }

    public function messages()
    {
        return [
            'titulo.required' => 'O campo título é obrigatório.',
            'titulo.string' => 'O título deve ser um texto válido.',

            'descricao.string' => 'A descrição deve ser um texto válido.',

            'prazo.date' => 'O prazo deve ser uma data válida.',

            'status.enum' => 'Status inválido. Use: pendente, em_andamento ou concluida.',

            'prioridade.enum' => 'Prioridade inválida. Use: baixa, media ou alta.',
        ];
    }
}