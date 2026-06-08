<?php

namespace App\Services;

use App\Models\Subtarefa;
use App\Models\Tarefa;
use Tymon\JWTAuth\JWTGuard;

class SubtarefaService
{

    public function checkDono(Subtarefa $sub)
    {
        if ($sub->user_id != $this->guard()->id()) {
            abort(403);
        }
    }
    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function find(int $id): Subtarefa
    {
        $sub = Subtarefa::with('tarefa.user')->findOrFail($id);
        $this->checkDono($sub);
        return $sub;
    }
    public function create(array $data): Subtarefa
    {
        $tarefa = Tarefa::with('user')->findOrFail($data['tarefa_id']);
        $usuario = $this->guard()->user();

        if ($tarefa->user_id !== $usuario->id) {
            abort(403);
        }
        if ($tarefa->status === 'concluida') {
            abort(422, 'Não é possível adicionar subtarefas em tarefas concluídas');
        }
        if ($tarefa->user->equipe !== $usuario->equipe) {
            abort(422, 'Usuário não pertence a equipe da tabela');
        }

        $data['user_id'] = $usuario->id;
        $sub = Subtarefa::create($data);
        return $sub;
    }
    public function update(int $id, array $data): Subtarefa
    {
        $sub = Subtarefa::with('tarefa.user')->findOrFail($id);
        $this->checkDono($sub);
        $sub->update($data);
        return $sub;
    }
    public function delete(int $id): void
    {
        $sub = Subtarefa::with('tarefa.user')->findOrFail($id);
        $this->checkDono($sub);
        $sub->delete();
    }
}
