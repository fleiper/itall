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
    public function rules(){
        return[
            'nome' => 'sometimes',
            'email' => ['sometimes', Rule::unique('users')->ignore(auth('api')->id())],
            'equipe' => ['sometimes', new Enum(Equipe::class)],
            'password'=> 'sometimes'
        ];
    }
}
