<?php

namespace App\Http\FormRequest\Aten;

use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreRequest extends FormRequest
{
 public function authorize()
    {
        return true;
    }
    public function rules() {
        return [
        'titulo' => 'required',
        'status' =>  new Enum (Status::class),
        'descricao' => 'nullable',
        ];
    }
    public function messages(){
        return[
            'titulo.required' => 'titulo Obrigatorio',
            'status.enum' => 'Valores inadequados',
            
            
        ];
    }
}