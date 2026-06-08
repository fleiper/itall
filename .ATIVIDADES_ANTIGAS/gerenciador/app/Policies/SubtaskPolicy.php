<?php

namespace App\Policies;

use App\Models\Subtask;
use App\Models\User;

class SubtaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Subtask $subtask): bool
    {
        $project = $subtask->task?->project;

        if (!$project) {
            return false;
        }

        return $project->created_by === $user->id
            || $project->members()->where('users.id', $user->id)->exists()
            || $subtask->responsible_id === $user->id
            || $subtask->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Subtask $subtask): bool
    {
        $project = $subtask->task?->project;

        if (!$project) {
            return false;
        }

        return $project->created_by === $user->id
            || $subtask->created_by === $user->id;
    }

    public function delete(User $user, Subtask $subtask): bool
    {
        $project = $subtask->task?->project;

        if (!$project) {
            return false;
        }

        return $project->created_by === $user->id
            || $subtask->created_by === $user->id;
    }
}