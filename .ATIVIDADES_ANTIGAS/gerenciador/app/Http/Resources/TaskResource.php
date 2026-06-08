<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'title' => $this->title,
            'description' => $this->description,
            'deadline' => $this->deadline,
            'status' => $this->status?->value,
            'priority' => $this->priority?->value,

            'project' => [
                'id' => $this->project?->id,
                'name' => $this->project?->name,
                'team' => $this->project?->team?->value,
            ],

            'responsible' => [
                'id' => $this->responsible?->id,
                'name' => $this->responsible?->name,
                'username' => $this->responsible?->username,
                'email' => $this->responsible?->email,
            ],

            'creator' => [
                'id' => $this->creator?->id,
                'name' => $this->creator?->name,
                'username' => $this->creator?->username,
                'email' => $this->creator?->email,
            ],

            'subtasks_count' => $this->whenCounted('subtasks'),

            'subtasks' => $this->whenLoaded('subtasks', function () {
                return $this->subtasks->map(function ($subtask) {
                    return [
                        'id' => $subtask->id,
                        'title' => $subtask->title,
                        'status' => $subtask->status?->value,
                        'priority' => $subtask->priority?->value,
                        'deadline' => $subtask->deadline,
                    ];
                });
            }),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}