<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;

class Signup extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules(){
        return [
            'nome' => 'required',
            'email' => 'required|unique:users,email',
            'password'=> 'required',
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
