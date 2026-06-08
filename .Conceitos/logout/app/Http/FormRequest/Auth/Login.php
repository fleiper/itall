<?php

namespace App\Http\FormRequest\Auth;

use App\Enums\Equipe;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class Login extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nome' => 'sometimes|required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required',
            'equipe' => new Enum(Equipe::class)
        ];
    }

    public function messages()
    {
        return [
            'nome.required' => 'Nome obrigatorio',
            'email.required' => 'Email obrigatorio',
            'email.exists' => 'Email não encontrado',
            'password.required' => 'Senha obrigatorio',
            'equipe.enum' => 'Dados invalidos: Desenvolvedor | Design'
        ];
    }
}
