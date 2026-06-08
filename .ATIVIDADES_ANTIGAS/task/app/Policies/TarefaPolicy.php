<?php

namespace App\Policies;

use App\Models\Tarefa;
use App\Models\User;

class TarefaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Tarefa $tarefa): bool
    {
        return $tarefa->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Tarefa $tarefa): bool
    {
        return $tarefa->user_id === $user->id;
    }

    public function delete(User $user, Tarefa $tarefa): bool
    {
        return $tarefa->user_id === $user->id;
    }
}