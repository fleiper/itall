<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;

class Signup extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'nome' =>  'required',
            'email' => 'required|unique:users,email',
            'password' => 'required',
        ];
    }
    public function messages()
    {
        return [
            'nome.required' => 'Nome é um campo obrigatorio',
            'email.required' => 'email é um campo obrigatorio',
            'email.unique' => 'Email não pode ser já cadastrado',
            'password.required' => 'Senha é um campo obrigatorio',

        ];
    }
}
