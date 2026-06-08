<?php

namespace App\Http\FormRequest\Task;

use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class Store extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules(){
        return[
            'titulo' => 'required',
            'descricao' => 'nullable',
            'prazo' => 'nullable',
            'prioridade' =>'nullable',
            'status' => new Enum(Status::class)
        ];
    }
}
