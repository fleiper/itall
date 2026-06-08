<?php

namespace App\Http\FormRequests\Task;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class Store extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules(){
        return[
            'nome' => 'required',
            'descricao'=> 'nullable',
            'prazo' => 'date|nullable',
            'prioridade' => ['nullable', new Enum(Prioridade::class)],
            'status' => [new Enum(Status::class)],
        ];
    }
    public function messages(){
        return [
            'nome.required' => 'Preencha o campo titulo',
            'status.enum' => 'Dados Invalidos'
        ];
    }
}
