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
            'nome' => 'sometimes',
            'email' => 'exists:users,email|sometimes',
            'password' => 'sometimes',
            'equipe'=> ['sometimes', new Enum(Equipe::class)]
        ];
    }
}
