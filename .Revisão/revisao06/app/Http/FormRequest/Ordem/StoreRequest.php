<?php

namespace App\Http\FormRequest\Ordem;

use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreRequest extends FormRequest
{

    public function authorize()
    {

        $create_validation = $this->input('user_id');
        $authId = auth('api')->id();

        if ($create_validation && $create_validation != $authId) {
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
