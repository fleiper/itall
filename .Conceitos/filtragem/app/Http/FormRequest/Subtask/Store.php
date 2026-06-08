<?php
namespace App\Http\FormRequest\Subtask;

use Illuminate\Foundation\Http\FormRequest;

class Store extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'descricao' => 'required|string',
            'status' => 'required|string', // ou Enum futuramente
            'tarefa_id' => 'required|exists:tarefas,id',
        ];
    }
}