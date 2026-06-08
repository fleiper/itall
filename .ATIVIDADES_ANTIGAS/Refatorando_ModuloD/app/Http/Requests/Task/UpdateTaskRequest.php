<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use App\Enums\Priority;
use App\Enums\Status;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id' => ['sometimes', 'required', 'integer', 'exists:projects,id'],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'deadline' => ['sometimes', 'required', 'date'],
            'status' => ['sometimes', 'required', Rule::enum(Status::class)],
            'priority' => ['sometimes', 'required', Rule::enum(Priority::class)],
            'responsible_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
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

            'status.required' => 'O status da tarefa é obrigatório.',
            'priority.required' => 'A prioridade da tarefa é obrigatória.',

            'responsible_id.required' => 'O responsável da tarefa é obrigatório.',
            'responsible_id.exists' => 'O responsável informado não existe.',
        ];
    }
}