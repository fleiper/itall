<?php

namespace App\Http\FormRequest\Task;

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
            'titulo' => 'sometimes|required',
            'descricao' => 'sometimes|nullable',
            'prazo' => 'sometimes|date|nullable',
            'prioridade' => ['sometimes','nullable', new Enum(Prioridade::class)],
            'status' => ['sometimes', new Enum(Status::class)]
        ];
    }
}
