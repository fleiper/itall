<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubtaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'task_id' => $this->task_id,
            'title' => $this->title,
            'description' => $this->description,
            'deadline' => $this->deadline,
            'status' => $this->status?->value,
            'priority' => $this->priority?->value,
            'created_by' => $this->created_by,
            'responsible_id' => $this->responsible_id,

            'task' => $this->whenLoaded('task', function () {
                return [
                    'id' => $this->task?->id,
                    'title' => $this->task?->title,
                ];
            }),

            'project' => $this->whenLoaded('task', function () {
                return [
                    'id' => $this->task?->project?->id,
                    'name' => $this->task?->project?->name,
                ];
            }),

            'responsible' => $this->whenLoaded('responsible', function () {
                return [
                    'id' => $this->responsible?->id,
                    'name' => $this->responsible?->name,
                    'username' => $this->responsible?->username,
                    'email' => $this->responsible?->email,
                ];
            }),

            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator?->id,
                    'name' => $this->creator?->name,
                    'username' => $this->creator?->username,
                    'email' => $this->creator?->email,
                ];
            }),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}