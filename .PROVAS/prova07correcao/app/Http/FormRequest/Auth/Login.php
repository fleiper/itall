<?php

namespace App\Http\FormRequest\Auth;

use Illuminate\Foundation\Http\FormRequest;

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
            'email' => 'required',
            'password' => 'required',
        ];
    }
    public function messages()
    {
        return [
            'email.required' => 'email é um campo obrigatorio',
            // 'email.unique' => 'Email não pode ser já cadastrado',
            'password.required' => 'Senha é um campo obrigatorio',

        ];
    }
}
// }
// <?php

// namespace App\Http\FormRequest\Auth;

// use Illuminate\Foundation\Http\FormRequest;
// use Illuminate\Validation\Rule;

// class Login extends FormRequest
// {

//     public function authorize()
//     {
//         return true;
//     }
//     public function rules()
//     {
//         return [
//             'nome' => 'sometimes',
//             'email' => ['required',Rule::unique('users')->ignore(auth('api')->id())],
//             'password' => 'required',
//         ];
//     }
//     public function messages()
//     {
//         return [
//             'email.required' => 'email é um campo obrigatorio',
//             'email.unique' => 'Email não pode ser já cadastrado',
//             'password.required' => 'Senha é um campo obrigatorio',

//         ];
//     }
// }
