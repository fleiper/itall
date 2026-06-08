<?php

namespace App\Http\FormRequest\Ordem;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\Status;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        $userIdFromRequest = $this->input('user_id');
        $authId = auth('api')->id();

        // se tentou enviar outro user_id → bloqueia
        if ($userIdFromRequest && $userIdFromRequest != $authId) {
            return false; // 🔥 Laravel retorna 403 automaticamente
        }

        return true;
    }
    public function rules()
    {
        return [
            'titulo' => 'required',
            'status' => Rule::in(Status::class),
            'descricao' => 'nullable',

        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function (Validator $validator) {

            $userIdFromRequest = $this->input('user_id');
            $authId = auth('api')->id();

            if ($userIdFromRequest && $userIdFromRequest != $authId) {
                abort(403, 'Não é permitido criar ordem para outro usuário');
            }
        });
    }
    public function messages()
    {
        return [
            'titulo.required' => 'O título é obrigatorio',

        ];
    }
}
