<?php
namespace App\Http\FormRequests\Medico;

use Illuminate\Foundation\Http\FormRequest;

class MedicoStoreRequests extends FormRequest{
      public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'nome' => 'required|string',
            'email' => 'required|string|unique:profissionais,email',
        ];
    }
}
