<?php

namespace App\Http\FormRequests\Auth;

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
            'email'=> 'required|unique:users,email',
            'password'=> 'required',
            'equipe'=> 'required', new Enum(Equipe::class),
        ];
    }
    public function messages(){
        return[
            'nome.required' => "Preencha o campo nome",
            'email.required' =>  "Preencha o campo email",
            'password.required' => "Preencha o campo senha",
            'equipe.required' => "Preencha o campo equipe",
            'email.unique' => "Email em uso. Insira outro!",
            'equipe.enum' => "Dados invalidos"
        ];
    }
}