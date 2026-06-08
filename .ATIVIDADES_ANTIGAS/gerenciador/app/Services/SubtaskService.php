<?php

namespace App\Services;

use App\Models\Subtask;
use App\Models\User;

class SubtaskService
{
    public function getUserSubtasks(User $user)
    {
        return Subtask::with(['task.project', 'responsible', 'creator'])
            ->where(function ($query) use ($user) {
                $query->where('responsible_id', $user->id)
                    ->orWhere('created_by', $user->id)
                    ->orWhereHas('task.project', function ($q) use ($user) {
                        $q->where('created_by', $user->id)
                          ->orWhereHas('members', function ($memberQuery) use ($user) {
                              $memberQuery->where('users.id', $user->id);
                          });
                    });
            })
            ->get();
    }

    public function createSubtask(array $data, User $user): Subtask
    {
        return Subtask::create([
            'task_id' => $data['task_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'deadline' => $data['deadline'] ?? null,
            'status' => $data['status'] ?? 'pending',
            'priority' => $data['priority'] ?? 'medium',
            'responsible_id' => $data['responsible_id'],
            'created_by' => $user->id,
        ])->load(['task.project', 'responsible', 'creator']);
    }

    public function updateSubtask(Subtask $subtask, array $data): Subtask
    {
        $subtask->update([
            'title' => $data['title'] ?? $subtask->title,
            'description' => $data['description'] ?? $subtask->description,
            'deadline' => $data['deadline'] ?? $subtask->deadline,
            'status' => $data['status'] ?? $subtask->status,
            'priority' => $data['priority'] ?? $subtask->priority,
            'responsible_id' => $data['responsible_id'] ?? $subtask->responsible_id,
        ]);

        return $subtask->fresh()->load(['task.project', 'responsible', 'creator']);
    }

    public function deleteSubtask(Subtask $subtask): void
    {
        $subtask->delete();
    }
}