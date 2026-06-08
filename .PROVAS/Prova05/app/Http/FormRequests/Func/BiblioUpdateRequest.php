<?php
namespace App\Http\FormRequests\Func;
use Illuminate\Foundation\Http\FormRequest;

class BiblioUpdateRequest extends FormRequest
{
  public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'nome' => 'sometimes',
            'email' => 'sometimes|unique:biblios,email'
        ];
    }
    public function messages()
    {
        return [
            'nome.required' => 'Nome é obrigatorio',
            'email.required' => 'email é obrigatorio',
            'email.unique' => 'Email não pode ser duplicado',

        ];
    }
}
