<?php

namespace App\Services;

use App\Models\Tarefa;
use Illuminate\Database\Eloquent\Collection;
use Tymon\JWTAuth\JWTGuard;
use App\Enums\Prioridade;
use App\Enums\Status;

class TarefasService
{
    public function dono(Tarefa $task)
    {
        if ($task->user_id !== $this->guard()->id()) {
            abort(403);
        }
    }
    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }

    public function all(array $filters = []): Collection
    {
        $allowedSorts = ['prazo', 'prioridade', 'titulo', 'status'];

        $sort = $filters['sort'] ?? 'prazo';
        $order = strtolower($filters['order'] ?? 'asc');

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'prazo';
        }

        $order = $order === 'desc' ? 'desc' : 'asc';

        $query = Tarefa::query()
            ->where('user_id', $this->guard()->id())

            ->when($filters['prioridade'] ?? null, fn($q, $v) => $q->prioridade($v))
            ->when($filters['status'] ?? null, fn($q, $v) => $q->status($v))
            ->when($filters['vencimento_antes'] ?? null, fn($q, $v) => $q->vencimentoAntes($v))
            ->when($filters['equipe'] ?? null, fn($q, $v) => $q->equipe($v));

        if ($sort === 'prioridade') {

            $query->orderByRaw(
                $order === 'asc'
                    ? "FIELD(prioridade, 'alta', 'media', 'baixa')"
                    : "FIELD(prioridade, 'baixa', 'media', 'alta')"
            );
        } else {
            $query->orderBy($sort, $order);
        }

        return $query->get();
    }

    public function find(int $id): Tarefa
    {
        $task = Tarefa::findOrFail($id);

        if ($task->user_id !== $this->guard()->id()) {
            abort(403);
        }

        return $task;
    }

    public function create(array $data): Tarefa
    {
        $data['user_id'] = $this->guard()->id();
        return Tarefa::create($data);
    }

    public function update(int $id, array $data): Tarefa
    {
        $task = Tarefa::with(['subtarefas', 'equipeApoio'])->findOrFail($id);

        if (($data['status'] ?? null) === 'concluida') {
            if ($task->subtarefas()->where('status', '!=', 'concluida')->exists()) {
                abort(422, 'existem subtarefas pendentes');
            }
        }
        if ($task->user_id !== $this->guard()->id()) {
            abort(403);
        }
        $task->update($data);
        return $task;
    }

    public function delete(int $id): void
    {
        $task = Tarefa::with('subtarefas')->findOrFail($id);

        if ($task->subtarefas()->where('status', 'pendente')->exists()) {
            abort(409, 'Tarefa possui Subtarefas pendentes');
        }
        if ($task->user_id !== $this->guard()->id()) {
            abort(403);
        }

        $task->delete();
    }
}
