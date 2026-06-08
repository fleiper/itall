<?php

namespace App\Http\FormRequest\Ent;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{

    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'status' => 'sometimes',
            'viagem_id' => 'sometimes|exists:viagems,id',
        ];
    }
}
