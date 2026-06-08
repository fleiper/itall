<?php

namespace App\Http\FormRequests\Task;

use Illuminate\Foundation\Http\FormRequest;

class Index extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // ordenação
            'campo' => 'sometimes|in:titulo,status,prioridade,prazo,created_at',
            'ordem' => 'sometimes|in:asc,desc',

            // filtros
            'status' => 'sometimes|in:pendente,andamento,concluida',
            'prioridade' => 'sometimes|in:baixa,media,alta',
            'equipe' => 'sometimes|string|max:100',

            'data_inicio' => 'sometimes|date',
            'data_fim' => 'sometimes|date|after_or_equal:data_inicio',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'ordem' => strtolower($this->ordem ?? 'asc'),
            'campo' => $this->campo ?? 'created_at',
        ]);
    }
}