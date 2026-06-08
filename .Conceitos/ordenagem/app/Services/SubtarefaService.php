<?php

namespace App\Services;

use App\Models\Subtarefa;
use App\Models\Tarefa;
use App\Models\User;
use Tymon\JWTAuth\JWTGuard;

class SubtarefaService
{

    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function checkDono(Subtarefa $sub)
    {
        if ($sub->tarefa->user_id !== $this->guard()->id()) {
            abort(403);
        }
    }
    public function create(array $data): Subtarefa
    {
       
        $tarefa = Tarefa::with('user')->findOrFail($data['tarefa_id']);

        // usuário autenticado (token)
        $usuario = $this->guard()->user();

        // 🔒 regra: só dono da tarefa pode criar subtarefa
        if ($tarefa->user_id !== $usuario->id) {
            abort(403);
        }

        // 🚫 não pode adicionar em tarefa concluída
        if ($tarefa->status === 'concluida') {
            abort(422, 'Não é possível adicionar subtarefa em tarefa concluída');
        }

        // 🧠 regra de equipe
        if ($tarefa->user->equipe !== $usuario->equipe) {
            abort(422, 'Usuário não pertence à equipe da tarefa');
        }

        // 🔥 aqui está a regra principal da sua pergunta
        $data['user_id'] = $usuario->id;

        return Subtarefa::create($data);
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
    public function find(int $id): Subtarefa
    {
        $sub = Subtarefa::with('tarefa.user')->findOrFail($id);
        $this->checkDono($sub);
        return $sub;
    }
}
