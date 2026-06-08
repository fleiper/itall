<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use App\Enums\Team;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'team' => ['required', Rule::enum(Team::class)],
            'members' => ['nullable', 'array'],
            'members.*' => ['integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'O título do projeto é obrigatório.',
            'description.required' => 'A descrição do projeto é obrigatória.',
            'team.required' => 'A equipe do projeto é obrigatória.',
            'members.array' => 'Os membros devem ser enviados como lista.',
            'members.*.exists' => 'Um ou mais usuários informados não existem.',
        ];
    }
}