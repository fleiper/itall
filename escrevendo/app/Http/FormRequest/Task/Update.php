<?php

namespace App\Http\FormRequest\Task;

use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class Update extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules(){
        return[
            'titulo' => 'sometimes|required',
            'descricao' => 'sometimes|nullable',
            'prazo' => 'sometimes|nullable',
            'prioridade' =>'sometimes|nullable',
            'status' => ['sometime', new Enum(Status::class)]
        ];
    }
}
