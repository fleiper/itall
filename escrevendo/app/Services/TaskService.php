<?php

namespace App\Services;

use App\Models\Tarefa;
use Illuminate\Database\Eloquent\Collection;
use Tymon\JWTAuth\JWTGuard;

class TaskService{

    public function guard():JWTGuard{
        return auth()->guard('api');
    }
    public function checkDono(Tarefa $task){
        if($task->user_id !== $this->guard()->id()){
            abort(403);
        }
    }
    public function all(array $filtros=[]) :Collection{
    return Tarefa::query()->usuario($this->guard()->id())->filtros($filtros)->ordenacao($filtros['campo'] ?? 'id', $filtros['ordem'] ?? 'asc')->get();
    }
      public function find(int $id) :Tarefa{
        $Tarefa = Tarefa::with('subtarefas')->findOrFail($id); //ifnluencia no with desses trechos
        $this->checkDono($Tarefa);
        return $Tarefa;
    }
      public function create(array $data) :Tarefa{
        $data['user_id'] = $this->guard()->id();
        return Tarefa::create($data);
    }
      public function update(int $id, array $data) :Tarefa{
        $Tarefa = Tarefa::with('subtarefas')->findOrFail($id); //ifnluencia no with desses trechos
        if($Tarefa->subtarefas()->where('status', '!=', 'concluida')->exists()){
            abort(422, 'existem subtarefas pendentes');
        }
        $this->checkDono($Tarefa);
        $Tarefa->update($data);
        return $Tarefa;
    }
      public function delete(int $id) :void{
        $Tarefa = Tarefa::with('subtarefas')->findOrFail($id); //ifnluencia no with desses trechos
        $this->checkDono($Tarefa);
        if($Tarefa->subtarefas()->where('status', 'pendente')->count() > 0){
            abort(409);
        }
        $Tarefa->delete();
    }
}