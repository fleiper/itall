<?php

namespace App\Http\FormRequests\Agenda;

use Illuminate\Foundation\Http\FormRequest;

class AgendaUpdateRequests extends FormRequest
{
     public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'sometimes|required|string',
            'descricao'=> 'sometimes|string|nullable',
            'status' => 'sometimes|required|string|',
            'profissionais_id' => 'sometimes|required|exists:profissionais,id'
        ];
    }
}
