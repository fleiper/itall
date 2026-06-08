<?php

namespace App\Http\FormRequest\Atendi;

use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class Update extends FormRequest
{

    public function authorize()
    {
        $um = $this->input('user_id');
        $dois = auth('api')->id();

        if ($um && $um != $dois) {
            return false;
        }
        return true;
    }
    public function rules()
    {
        return [
            'titulo' =>  'sometimes|required',
            'status' =>  ['sometimes', new Enum(Status::class)],
            'descricao' => 'sometimes|nullable'
        ];
    }
    public function messages()
    {
        return [
            'titulo.required' => 'Titulo é um campo obrigatorio',
            'status.enum' => 'Dados Invalido. O sistema aceita: Pendente | Em_andamento | Concluido',

        ];
    }
}
