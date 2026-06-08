<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use App\Enums\Role;
use App\Enums\Team;

class SignupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            //unique:users,username. Isso significa: valor enviado para username não pode já existir na coluna username da tabela users.
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::enum(Role::class)],
            'team' => ['nullable', Rule::enum(Team::class)],

            'password' => [
                'required',
                'confirmed',
                Password::min(6),
         ],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $role = $this->input('role');
            $team = $this->input('team');
            if (in_array($role, ['developer', 'designer']) && empty($team)) {
                $validator->errors()->add(
                    'team',
                    'Usuários com papel developer ou designer devem possuir uma equipe.'
                );
            }
            if ($role === 'manager' && !empty($team)) {
                $validator->errors()->add(
                    'team',
                    'Usuários manager não devem possuir equipe.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome é obrigatório.',
            'username.required' => 'O username é obrigatório.',
            'username.unique' => 'Este username já está em uso.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'role.required' => 'O papel do usuário é obrigatório.',
            'password.required' => 'A senha é obrigatória.',
            'password.confirmed' => 'A confirmação da senha não confere.',
        ];
    }
} 