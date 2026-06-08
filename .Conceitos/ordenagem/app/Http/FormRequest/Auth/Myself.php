<?php

namespace App\Http\FormRequest\Auth;

use App\Enums\Equipe;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class Myself extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'nome' => 'required',
            'email' => ['required', Rule::unique('users')->ignore(auth('api')->id())],
            'equipe' => new Enum(Equipe::class),
            'password' => 'required'
        ];
    }
    public function messages(){
        return[
            'nome.required' => 'nome obrigatorio',
            'email.required' => 'email obrigatorio',
            'email.unique' => 'email não pode ser cadastrado duas vezes',
            'password.required' => 'Senha obrigatoria',
            'equipe.enum' => 'desenvolvedor ou designer'
        ];
    }
}
