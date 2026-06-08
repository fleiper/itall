<?php

namespace App\Http\FormRequest\Auth;

use App\Enums\Equipe;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class Signup extends FormRequest{
    public function authorize(){
        return true;
    }
    public function rules(){
        return[
            'nome' => 'required',
            'email' => 'required|unique:users,email',
            'password'=> 'required',
            'equipe'=> new Enum(Equipe::class)
        ];
    }
    public function messages(){
        return[
            'nome.required' => 'Nome obrigatorio',
            'email.required' => 'Email obrigatorio',
            'email.unique'=> 'Email não pode ser duplicado',
            'password.required'=> 'Senha obrigatorio',
            'equipe.enum' => 'Dados invalidos: Desenvolvedor | Design'
        ];
    }
}
