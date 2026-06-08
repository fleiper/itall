<?php
namespace App\Http\FormRequest\Subtask;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'descricao' => 'sometimes|required|string',
            'status' => 'sometimes|string',
        ];
    }
}