<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;

class Login extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules(){
        return [
            'email' => 'required|unique:users,email',
            'password'=> 'required',
        ];
    }
    public function messages(){
        return[
            'email.unique' => 'Email em uso',
            'email.required' => 'email obrigatorio',
            'password.required' => 'senha obrigatoria'
        ];
    }
}
