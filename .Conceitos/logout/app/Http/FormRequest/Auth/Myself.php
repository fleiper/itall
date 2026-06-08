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
            'nome' => 'sometimes|required',
            'email' => ['sometimes', 'required', Rule::unique('users')->ignore(auth('api')->id())],
            'password' => 'sometimes|required',
            'equipe' => new Enum(Equipe::class)

        ];
    }
    public function messages()
    {
        return [
            'nome.required' => 'Nome obrigatorio',
            'email.required' => 'Email obrigatorio',
            'email.unique' => 'Email não pode ser duplicado',
            'password.required' => 'Senha obrigatorio',
            'equipe.enum' => 'Dados invalidos: Desenvolvedor | Design'

        ];
    }
}
