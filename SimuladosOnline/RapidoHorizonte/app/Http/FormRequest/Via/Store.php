<?php

namespace App\Http\FormRequest\Via;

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
            'destino' => 'required',
            'prazo' => 'required',
            'prioridade' => ['required', new Enum(Prioridade::class)],
            'status' => ['required', new Enum(Status::class)],
            'frota' => 'required',
        ];
    }
}
