<?php

namespace App\Http\FormRequests\Livro;

use Illuminate\Foundation\Http\FormRequest;

class LivroUpdateRequests extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'sometimes',
            'descricao' => 'sometimes|nullable',
            'biblioteca_id' => 'sometimes| required|exists:biblios,id'
        ];
    }
    public function messages()
    {
        return [
            'titulo.required' => 'Nome é obrigatorio',
            'biblioteca_id.required' => 'Precisa haver id do Bibliotecario',
            'biblioteca_id.exists' => 'Id precisa ser valido',

        ];
    }
}
