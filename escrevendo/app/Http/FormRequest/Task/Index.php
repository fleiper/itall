<?php

namespace App\Http\FormRequest\Task;

use App\Enums\Equipe;
use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class Index extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'campo' => 'sometimes|in:titulo,status,prioridade,prazo,created_at',
            'ordem' => 'sometimes|in:asc,desc',

            'status' => ['sometimes', new Enum(Status::class)],
            'prioridade' => ['sometimes','nullable', new Enum(Prioridade::class)],
            'equipe' => ['sometimes', new Enum(Equipe::class)],
            'data_inicio' => 'sometimes|date',
            'data_fim' => 'sometimes|date|after_or_equal:data_inicio'
        ];
    }
    public function prepareForValidation(): void
    {
        $this->merge([
            'ordem' => strtolower($this->ordem ?? 'asc'),
            'campo' => $this->campo ?? 'created_at'
        ]);
    }
}
