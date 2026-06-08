<?php

namespace App\Http\FormRequests\Sub;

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
    public function rules(){
        return[
            'descricao'=> 'sometimes',
            'status' => 'sometimes|in:pendente,concluido',
            'tarefa_id'=> 'sometimes|required'
        ];
    }
    public function messages(){
        return [
            'descricao.required' => 'Preencha o campo descrição',
            'status.in' => 'Dados Invalidos',
            'tarefa_id' => 'Por favor, insira id da tarefa'
        ];
    }
}
