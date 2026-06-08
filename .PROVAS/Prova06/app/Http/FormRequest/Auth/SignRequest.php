<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;

class SignRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'nome' => 'required',
            'email' => 'email|unique:users,email|required',
             'password' => 'required'

        ];
    }
    public function messages()
    {
        return [
            'nome.required' => 'Insira um nome',
            'email.required' => 'Insira um email',
            'email.unique' => 'O email não pode ser duplicado',
            'password.required' => 'Insira uma senha'
            // 'email.email' => 'O email deve ser valído'
        ];
    }
}
