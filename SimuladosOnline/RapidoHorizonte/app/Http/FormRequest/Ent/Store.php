<?php

namespace App\Http\FormRequest\Ent;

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
            'status' => 'required',
            'viagem_id' => 'required|exists:viagems,id',
        ];
    }
}
