<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalcularRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'expressao' => 'required|string'
        ];
    }

    public function messages(): array
    {
        return [
            'expressao.required' => 'Campo expressao é obrigatório'
        ];
    }
}