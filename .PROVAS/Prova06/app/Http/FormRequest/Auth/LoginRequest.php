<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'email' => 'required',
             'password' => 'required'

        ];
    }
    public function messages(){
        return[
            'email.required' => 'Insira um email',
            'email.unique' => 'O email não pode ser duplicado'
            // 'email.email' => 'O email deve ser valído'
        ];
    }
}
