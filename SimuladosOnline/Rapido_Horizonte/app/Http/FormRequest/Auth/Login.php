<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;

class Login extends FormRequest{
    public function authorize(){
        return true;
    }
    public function rules(){
        return[
            'nome'=>'sometimes',
            'email' => 'exists:users,email|sometimes',
            'equipe' => 'sometimes',
            'password'=> 'sometimes'
        ];
    }
}