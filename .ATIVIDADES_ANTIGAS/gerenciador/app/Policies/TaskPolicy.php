<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $task->created_by === $user->id
            || $task->responsible_id === $user->id
            || $task->project->created_by === $user->id
            || $task->project->members()->where('users.id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Task $task): bool
    {
        return $task->created_by === $user->id
            || $task->project->created_by === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $task->created_by === $user->id
            || $task->project->created_by === $user->id;
    }
}