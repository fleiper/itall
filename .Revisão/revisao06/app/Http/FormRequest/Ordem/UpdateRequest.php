<?php

namespace App\Http\FormRequest\Ordem;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Status;
use Illuminate\Validation\Rules\Enum;

class UpdateRequest extends FormRequest
{

    public function authorize()
    {
         $create_validation = $this->input('user_id');
        $authId = auth('api')->id();

        if($create_validation && $create_validation != $authId){
            return false;
        }
        return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'sometimes|required',
            'status' => ['sometimes',  new Enum(Status::class)],
            'descricao'=>'nullable|sometimes'
        ];
    }
    public function messages(){
        return[
            'titulo.required' => 'Titulo obrigatorio',
            'status.enum' =>  'status invalido, utilize: pendente, em_andamento, concluido'
        ];
    }
}
