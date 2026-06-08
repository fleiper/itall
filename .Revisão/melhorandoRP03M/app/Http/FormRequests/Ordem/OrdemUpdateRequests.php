<?php

namespace App\Http\FormRequests\Ordem;
use Illuminate\Foundation\Http\FormRequest;

class OrdemUpdateRequests extends FormRequest{
    public function authorize():bool{
        return true;
    }
    public function rules():array{
        return [
            'titulo' => 'sometimes|required|string',
            'descricao' =>'sometimes|nullable|string',
            'status' => 'sometimes|required|string',
            'colaborador_id' => 'sometimes|required|exists:colaboradores,id'
        ];
    }
    public function messages():array{
        return [
            'titulo.required' => 'O campo título é obrigatório',
            'titulo.string' => 'O campo título deve ser uma string',
            'descricao.string' => 'O campo descrição deve ser uma string',
            'status.required' => 'O campo status é obrigatório',
            'status.string' => 'O campo status deve ser uma string',
            'colaborador_id.required' => 'O campo colaborador_id é obrigatório',
            'colaborador_id.exists' => 'O colaborador selecionado não existe'

        ];
    }
}