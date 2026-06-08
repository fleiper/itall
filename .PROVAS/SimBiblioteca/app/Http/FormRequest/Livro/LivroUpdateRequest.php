<?php

namespace App\Http\FormRequest\Livro;

use Illuminate\Foundation\Http\FormRequest;

class LivroUpdateRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }
      public function rules(){
        return [
            'nome' => 'sometimes|required',
            'email' => 'sometimes|email'
        ];
    }
    public function messages(){
        return [
            'nome.required' => 'nome é obrigatorio',
            'email.unique' => 'não pode haver duplicação de email',
            'email.required' => 'email é obrigatorio'
        ];
    }

}
