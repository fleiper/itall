<?php

namespace App\Http\FormRequests\Agenda;

use Illuminate\Foundation\Http\FormRequest;

class AgendaStoreRequests extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'required|string',
            'descricao'=> 'string|nullable',
            'status' => 'required|string|',
            'profissionais_id' => 'required|exists:profissionais,id'
        ];
    }
}
