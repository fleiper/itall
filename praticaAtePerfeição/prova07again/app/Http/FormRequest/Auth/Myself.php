<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Myself extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules(){
        return [
            'nome' => 'sometimes|required',
            'email' => ['sometimes','required',Rule::unique('users')->ignore(auth('api')->id())],
            'password'=> 'sometimes|required',
        ];
    }
    public function messages(){
        return[
            'nome.required' => 'Nome obrigatorio',
            'email.unique' => 'Não pode email duplicado',
            'email.required' => 'email obrigatorio',
            'password.required' => 'senha obrigatoria'
        ];
    }
}
