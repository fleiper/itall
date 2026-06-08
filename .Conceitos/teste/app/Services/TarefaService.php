<?php

namespace App\Services;

use App\Models\Tarefa;
use CachingIterator;
use Illuminate\Support\Collection;
use Tymon\JWTAuth\JWTGuard;

class TarefaService
{
    public function checkDono(Tarefa $task)
    {
        if ($task->user_id !== $this->guard()->id()) {
            abort(403);
        }
    }
    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function all(array $filtros = []): Collection
    {
        return Tarefa::query()->usuario($this->guard()->id())->filtros($filtros)->ordenacao($filtros['campo'], $filtros['ordem'])->get();
    }
    public function find(int $id): Tarefa
    {
        $task = Tarefa::with('subtarefas')->findOrFail($id);
        $this->checkDono($task);
        return $task;
    }
    public function create(array $data): Tarefa
    {
        $data['user_id'] = $this->guard()->id();
        return Tarefa::create($data);
    }
    public function update(int $id, array $data): Tarefa
    {
        $task = Tarefa::findOrFail($id);
        if ($task->subtarefa()->where('status', '!=', 'concluida')->exists()) {
            abort(422, 'Existem subtarefas pendentes');
        }
        $this->checkDono($task);
        $task->update($data);
        return $task;
    }
    public function delete(int $id): void
    {
        $task = Tarefa::with('subtarefas')->findOrFail($id);

        $this->checkDono($task);
        if ($task->subtarefas()->where('status', 'pendente')->count() > 0) {
            abort(409);
        }
        $task->delete();
    }
}
