<?php

namespace App\Http\Requests\Subtask;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Status;
use App\Enums\Priority;

class UpdateSubtaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'priority' => ['nullable', Rule::enum(Priority::class)],
            'responsible_id' => ['sometimes', 'exists:users,id'],
        ];
    }
}