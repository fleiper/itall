<?php

namespace App\Http\FormRequests\Auth;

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
            'nome' => 'sometimes',
            'email' => ['sometimes', Rule::unique('users')->ignore(auth('api')->id())],
            'password' => 'sometimes',
            'equipe' => 'sometimes',
            new Enum(Equipe::class)
        ];
    }
    public function messages()
    {
        return [
            'nome.required' => "Preencha o campo nome",
            'email.required' =>  "Preencha o campo email",
            'password.required' => "Preencha o campo senha",
            'equipe.required' => "Preencha o campo equipe",
            'email.unique' => "Email em uso. Insira outro!",
            'equipe.enum' => "Dados invalidos"

        ];
    }
}
