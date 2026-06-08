<?php
namespace App\Http\FormRequests\Ordem;
use Illuminate\Foundation\Http\FormRequest;

class OrdemStoreRequest extends FormRequest{
    public function authorize(){
        return true;
    }
  public function rules()
    {
        return [
            'titulo' => 'required|string',
            'descricao' => 'required|string|nullable',
            'status' => 'required',
            'colaborador_id' => 'required|exists:colabolador,id'
        ];
    }
    public function messages()
    {
        return [
            'titulo.required' => 'título é obrigatório',
            'titulo.string' => 'título deve ser textual',
            'descricao.string'=>'descrição precisa ter informações de texto',
            'colaborador_id.required' => 'precisa haver insira um id de colaborador',
            'colaborador_id.exists' => 'colaborador deve ser valido (não existe esse colaborador)',

        ];
    }
}