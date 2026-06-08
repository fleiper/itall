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
        return $subtask->created_by === $user->id
            || $subtask->responsible_id === $user->id
            || $subtask->task->project->members()->where('user_id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Subtask $subtask): bool
    {
        return $subtask->created_by === $user->id
            || $subtask->responsible_id === $user->id
            || $subtask->task->project->created_by === $user->id;
    }

    public function delete(User $user, Subtask $subtask): bool
    {
        return $subtask->created_by === $user->id
            || $subtask->task->project->created_by === $user->id;
    }
}