<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TarefaRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'titulo' => 'required|string',
            'status' => 'required|in:PENDENTE,EM_ANDAMENTO,CONCLUIDA',
            'projeto_id' => 'required|integer'
        ];
    }
}