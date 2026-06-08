<?php

namespace App\Http\FormRequest\Subtask;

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
            'descricao' => 'required',
            'tarefa_id' =>'exists:tarefas,id',
            'status' => 'in:pendente,concluida'
        ];
    }
}
