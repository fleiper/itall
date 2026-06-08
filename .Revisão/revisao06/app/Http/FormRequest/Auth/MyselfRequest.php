<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MyselfRequest extends FormRequest
{
    public function authorize()
    {
        return auth('api')->check();
    }

    public function rules()
    {
        return [
            'nome' => 'sometimes|required|string',
            'email' => ['sometimes','required','email',Rule::unique('users')->ignore(auth('api')->id()),
            ],

            'password' => 'sometimes|required|min:6',
        ];
    }

    public function messages()
    {
        return [
            'email.unique' => 'Este email já está em uso',
            'password.min' => 'A senha deve ter no mínimo 6 caracteres',
        ];
    }
}
