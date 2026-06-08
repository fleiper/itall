<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use App\Enums\Priority;
use App\Enums\Status;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'priority' => ['nullable', Rule::enum(Priority::class)],
            'responsible_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'project_id.required' => 'O projeto da tarefa é obrigatório.',
            'project_id.exists' => 'O projeto informado não existe.',

            'title.required' => 'O título da tarefa é obrigatório.',
            'description.required' => 'A descrição da tarefa é obrigatória.',

            'deadline.required' => 'O prazo da tarefa é obrigatório.',
            'deadline.date' => 'Informe uma data válida para o prazo.',
            'deadline.after_or_equal' => 'O prazo não pode ser anterior à data atual.',

            'responsible_id.required' => 'O responsável da tarefa é obrigatório.',
            'responsible_id.exists' => 'O responsável informado não existe.',
        ];
    }
}