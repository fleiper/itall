<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubtaskResource extends JsonResource
{
    /**
     * Transform the resource into an array<string, mixed>.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'task_id' => $this->task_id,
            'title' => $this->title,
            'description' => $this->description,
            'deadline' => $this->deadline?->format('Y-m-d'),
            'status' => $this->status?->value,
            'priority' => $this->priority?->value,
            'responsible_id' => $this->responsible_id,
            'created_by' => $this->created_by,

            'creator' => new UserResource($this->whenLoaded('creator')),
            'responsible' => new UserResource($this->whenLoaded('responsible')),

            'task' => $this->whenLoaded('task', function () {
                return [
                    'id' => $this->task->id,
                    'title' => $this->task->title,
                ];
            }),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}