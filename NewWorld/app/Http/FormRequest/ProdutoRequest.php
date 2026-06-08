<?php

namespace App\Http\FormRequest;

use Illuminate\Foundation\Http\FormRequest;

class ProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'gtin' => [
                'required',
                'regex:/^\d{13,14}$/',
                'unique:produtos,gtin'
            ],

            'nome_en' => [
                'required',
                'string',
                'max:100'
            ],

            'nome_fr' => [
                'required',
                'string',
                'max:100'
            ],

            'descricao_en' => [
                'required',
                'string'
            ],

            'descricao_fr' => [
                'required',
                'string'
            ],

            'marca' => [
                'required',
                'string',
                'max:50'
            ],

            'origem' => [
                'required',
                'string',
                'max:50'
            ],

            'peso_embalado' => [
                'required',
                'numeric',
                'min:0'
            ],

            'peso_liquido' => [
                'required',
                'numeric',
                'min:0'
            ],

            'conteudo_liquido' => [
                'required',
                'string',
                'max:50'
            ],

            'unidade_medida' => [
                'required',
                'string',
                'max:10'
            ],

            'empresa_id' => [
                'required',
                'exists:empresas,id'
            ],

            'imagem' => [
                'nullable',
                'image'
            ]
        ];
    }
}