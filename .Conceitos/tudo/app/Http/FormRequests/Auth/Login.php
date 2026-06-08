<?php

namespace App\Http\FormRequests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class Login extends FormRequest{

    public function authorize(){
        return true;
    }
    public function rules(){
        return[
            'email'=> 'required|exists:users,email',
            'password'=> 'required',
        ];
    }
    public function messages(){
        return[
            'email.required' =>  "Preencha o campo email",
            'password.required' => "Preencha o campo senha",
            'email.exists' => "Email em uso. Insira outro!"
        ];
    }
}