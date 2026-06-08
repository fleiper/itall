<?php

namespace App\Http\FormRequests\Livro;

use Illuminate\Foundation\Http\FormRequest;

class LivroStoreRequests extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'required',
            'descricao' => 'nullable',
            'bibliotecario_id' => 'required|exists:biblios,id'
        ];
    }
    public function messages()
    {
        return [
            'titulo.required' => 'titulo é obrigatorio',
            'bibliotecario_id.required' => 'Precisa haver id do Bibliotecario',
            'bibliotecario_id.exists' => 'Id precisa ser valido',
        ];
    }
}
