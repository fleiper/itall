<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;

class Signup extends FormRequest{
    public function authorize(){
        return true;
    }
    public function rules(){
        return[
            'nome'=>'required',
            'email' => 'unique:users,email|required',
            'equipe' => 'required',
            'password'=> 'required'
        ];
    }
}