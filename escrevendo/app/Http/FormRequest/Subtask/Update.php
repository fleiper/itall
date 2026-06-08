<?php

namespace App\Http\FormRequest\Subtask;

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
            'descricao' => 'sometimes',
            'tarefa_id' =>'sometimes|exists:tarefas,id',
            'status' => 'sometimes|in:pendente,concluida'
        ];
    }
}
