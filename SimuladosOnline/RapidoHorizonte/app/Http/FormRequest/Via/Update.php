<?php
namespace App\Http\FormRequest\Via;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
class Update extends FormRequest{
    public function authorize(){
        return true;
    }
    public function rules(){
        return [
            'titulo' => 'sometimes',
            'destino' => 'sometimes',
            'prazo' => 'sometimes',
            'prioridade' => ['sometimes', new Enum(Prioridade::class)],
            'status' => ['sometimes', new Enum(Status::class)],
            'frota' => 'sometimes'
            
        ];
    }
}