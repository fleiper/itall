<?php

namespace App\Http\FormRequest\Ordem;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'sometimes|required',
            'descricao' => 'sometimes|nullable',
            'status' => 'sometimes|required',
            'user_id' => 'sometimes|required|exists:users,id',
        ];
    }
    public function messages()
    {
        return [
            'titulo.required' => 'O título é obrigatorio'
        ];
    }
}
