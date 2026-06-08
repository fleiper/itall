<?php

namespace App\Services;

use App\Models\Subtarefa;
use App\Models\Tarefa;
use Tymon\JWTAuth\JWTGuard;

class SubtaskService
{

    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function checkDono(Subtarefa $sub){
        if($sub->user_id !== $this->guard()->id()){
            abort(403);
        }
    }
    public function find(int $id): Subtarefa{
        $sub = Subtarefa::with('tarefa.apoioEquipe')->findOrFail($id);
        $this->checkDono($sub);
        return $sub;
    }
    public function create(array $data): Subtarefa{
        $task = Tarefa::with('user')->findOrFail($data['tarefa_id']);
        $user = $this->guard()->user();

        if($task->user_id !== $user->id){
            abort (403);
        }
        if($task->status === 'concluida'){
            abort(422, 'Não é possivel adicionar subtarefas em tarefas concluidas');
        }
        if($task->user->equipe !== $user->equipe){
            abort(422, 'Usuário não pertece a equipe da tabela');
        }

        $data['user_id'] = $user->id;
        return Subtarefa::create($data);
    }
    public function update(int $id, array $data): Subtarefa{
        $sub = Subtarefa::findOrFail($id);
        $this->checkDono($sub);
        $sub->update($data);
        return $sub;
    }
    public function delete(int $id):void{
        $sub = Subtarefa::with('tarefa.apoioEquipe')->findOrFail($id);
        $this->checkDono($sub);
        $sub->delete();
    }
}
