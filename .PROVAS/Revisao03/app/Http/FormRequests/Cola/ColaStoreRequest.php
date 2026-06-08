<?php
namespace App\Http\FormRequests\Cola;
use Illuminate\Foundation\Http\FormRequest;
class ColaStoreRequest extends FormRequest{
    public function authorize(){
        return true;
    }
    public function rules(){
        return [
        'nome' => 'required|string',
        'email' => 'required|string|unique|exist:colaboladores,email'
        ];
    }
    public function messages(){
        return[
        'nome.required' => 'Nome é obrigatório',
        'nome.string' => 'Nome deve ser textual',
        'email.required' => 'precisar ter email',
        'email.string' => 'email deve ser valido',
        'email.unique' => 'Email cadastrado. Insira Outro',

        ];
    }
}