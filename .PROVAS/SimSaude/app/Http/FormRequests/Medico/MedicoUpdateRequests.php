<?php
namespace App\Http\FormRequests\Medico;

use Illuminate\Foundation\Http\FormRequest;

class MedicoUpdateRequests extends FormRequest{
  public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'nome' => 'sometimes|required|string',
            'email' => 'sometimes|required|string|unique:profissionais,email',
        ];
    }
}

