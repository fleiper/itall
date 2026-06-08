<?php

namespace App\Http\FormRequest\Task;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class Store extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'required',
            'descricao' => 'nullable',
            'prazo' => 'date|nullable',
            'prioridade' => ['nullable', new Enum(Prioridade::class)],
            'status' => ['required', new Enum(Status::class)]
        ];
    }
}
