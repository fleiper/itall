<?php

namespace App\Http\FormRequest\Profi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MyselfRequest extends FormRequest
{

   public function authorize()
    {
    
        return true;
    }
    public function rules() { //SERM SOMETIMES | ESTUDAR AGAIN
        return [
        'nome' => 'sometimes|required',
        'email' =>  ['sometimes', 'required', Rule::unique('users')->ignore(auth('api')->id())], // erro: $this->auth('api'))
        'password' => 'sometimes|required',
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
