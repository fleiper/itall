<?php

namespace App\Services;

use App\Models\Tarefa;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class TarefaService
{
    public function listar(): Collection
    {
        return Tarefa::with('user')->get();
    }

    public function find(int $id): Tarefa
    {
        return Tarefa::with('user')->findOrFail($id);
    }

    public function create(array $data): Tarefa
    {
        $this->ensureUserExists($data['user_id']);
        return Tarefa::create($data);
    }

    public function update(int $id, array $data): Tarefa
    {
        $task = Tarefa::findOrFail($id);
        if (isset($data['user_id'])) {
            $this->ensureUserExists($data['user_id']);
        }
        $task->update($data);
        return $task;
    }

    public function delete(int $id): void
    {
        $task = Tarefa::find($id);
        $task->delete();
    }

    private function ensureUserExists(int $userId): void
    {
        if (!User::where('id', $userId)->exists()) {
            throw new Exception('Usuário não existe');
        }
    }
}
