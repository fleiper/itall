<?php

namespace App\Http\FormRequest\Profi;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules() {
        return [
        'email' =>'required',
        'password' => 'required',
        ];
    }
    public function messages(){
        return[
            'email.required' => 'email obrigatorio',
            'password.required' => 'Senha Obrigatoria'
        ];
    }
}
