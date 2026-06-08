<?php

namespace App\Http\Requests\Subtask;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use App\Enums\Priority;
use App\Enums\Status;

class StoreSubtaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'task_id' => ['required', 'integer', 'exists:tasks,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['nullable', 'date'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'priority' => ['nullable', Rule::enum(Priority::class)],
            'responsible_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'task_id.required' => 'A tarefa vinculada é obrigatória.',
            'task_id.exists' => 'A tarefa informada não existe.',

            'title.required' => 'O título da subtarefa é obrigatório.',
            'description.required' => 'A descrição da subtarefa é obrigatória.',

            'deadline.date' => 'Informe uma data válida para o prazo.',

            'responsible_id.required' => 'O responsável da subtarefa é obrigatório.',
            'responsible_id.exists' => 'O responsável informado não existe.',
        ];
    }
}