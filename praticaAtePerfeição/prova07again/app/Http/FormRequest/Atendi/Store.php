<?php

namespace App\Http\FormRequest\Ordem;

use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class Store extends FormRequest
{

    public function authorize()
    {
        $decideNome = $this->input('user_id');
        $outrodecidenome = auth('api')->id();

        if($decideNome && $decideNome != $outrodecidenome){
            return false;
        }
        $um = $this->input('user_id');
        $dois = auth('api')->id();
        if($um && $um != $dois){
            return false;
        }
     return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'required',
            'status' => new Enum(Status::class)

        ];
    }
    public function messages()
    {
        return [
            'titulo.required' => 'Titulo obrigatorio',
            'status.enum' =>  'status invalido, utilize: pendente, em_andamento, concluido'
        ];
    }
}
