<?php

namespace App\Http\FormRequest\User;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }
     public function rules()
    {
        return [
            'titulo' => 'sometimes|required',
            'descricao'=> 'sometimes|nullable',
            'status' => 'sometimes|required',
            'bibliotecario_id' => 'sometimes|required|exists:bibliotecario,id'
        ];
    }
    public function messages()
    {
        return [
            'nome.required' => 'nome é obrigatorio',
            'bibliotecario_id.exists' => 'bibliotecario_id deve ser uma informação valida',
            'bibliotecario_id.required' => 'precisa haver id do bibliotecario'
        ];
    }
}


