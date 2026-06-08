<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubtarefaRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'titulo' => 'required|string',
            'concluida' => 'sometimes|boolean',
            'tarefa_id' => 'required|integer'
        ];
    }
}