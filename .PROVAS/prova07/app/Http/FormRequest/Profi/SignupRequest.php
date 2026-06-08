<?php

namespace App\Http\FormRequest\Profi;

use Illuminate\Foundation\Http\FormRequest;

class SignupRequest extends FormRequest
{

   public function authorize()
    {
        return true;
    }
    public function rules() {
        return [
        'nome' => 'required',
        'email' => 'required|unique:users,email',
        'password' => 'required',
        ];
    }
    public function messages(){
        return[
            'nome.required' => 'Nome Obrigatorio',
            'email.required' => 'email obrigatorio',
            'email.unique'=> 'Email não pode ser duplicado',
            'password.required' => 'Senha Obrigatoria'
        ];
    }
}
