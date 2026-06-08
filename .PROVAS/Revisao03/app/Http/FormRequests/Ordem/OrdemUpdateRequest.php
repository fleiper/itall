<?php

namespace App\Http\FormRequests\Ordem;
use Illuminate\Foundation\Http\FormRequest;



class OrdemUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'sometimes|required|string',
            'descricao' => 'sometimes|string|nullable',
            'status' => 'sometimes|required',
            'colaborador_id' => 'sometimes|required|exists:colabolador,id'
        ];
    }
    public function messages()
    {
        return [
            'titulo.required' => 'título é obrigatório',
            'titulo.string' => 'título deve ser textual',
            'descricao.string'=>'descrição precisa ter informações de texto',
            'colaborador_id.required' => 'precisa haver insira um id de colaborador',
            'colaborador_id.exists' => 'colaborador deve ser valido (não existe esse colaborador)',

        ];
    }
}
