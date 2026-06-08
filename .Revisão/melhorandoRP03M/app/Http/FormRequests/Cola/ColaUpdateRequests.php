<?php

namespace App\Http\FormRequests\Cola;

use Illuminate\Foundation\Http\FormRequest;

class ColaUpdateRequests extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'nome' => 'sometimes|required|string',
            'email' => 'required|email|unique:colaboradores,email',
        ];
    }
    public function messages(): array
    {
        return [
            'nome.required' => 'O campo nome é obrigatório',
            'nome.string' => 'O campo nome deve ser uma string',
            'email.required' => 'O campo email é obrigatório',
            'email.email' => 'O campo email deve ser um email válido',
            'email.unique' => 'O email já está em uso'
        ];
    }
}
