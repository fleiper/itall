<?php

namespace App\Http\Requests\Task;

use App\Enums\Priority;
use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'deadline' => ['sometimes', 'nullable', 'date'],
            'status' => ['sometimes', Rule::enum(Status::class)],
            'priority' => ['sometimes', Rule::enum(Priority::class)],
            'responsible_id' => ['sometimes', 'exists:users,id'],
        ];
    }
}