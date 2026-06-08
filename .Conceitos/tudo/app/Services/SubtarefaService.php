<?php

namespace App\Services;

use App\Models\Sub;
use App\Models\Tarefa;
use Tymon\JWTAuth\JWTGuard;
class SubtarefaService{

    public function guard():JWTGuard{
        return auth()->guard('api');
    }
    public function checkDono(Sub $sub){
        if($sub->user_id !== $this->guard()->id()){
            abort(403);
        }
    }
    public function find(int $id) :Sub{
       
        $sub = Sub::with('tarefa')->findOrFail($id);
        $this->checkDono($sub);
        return $sub;
    }
    public function update(int $id, array $data):Sub{
        $sub = Sub::with('tarefa')->findOrFail($id);
        $this->checkDono($sub);
        $sub->update($data);
        return $sub;
    }
    public function delete(int $id):void{
        $sub = Sub::with('tarefa')->findOrFail($id);
        $this->checkDono($sub);
        $sub->delete();
    }
    public function create(array $data){
         $tarefa = Tarefa::with('user')->findOrFail($data['tarefa_id']);
        $usuario = $this->guard()->user();

        if($tarefa->user_id !== $usuario->id){
            abort(403);
        }
        if($tarefa->user->equipe !== $usuario->equipe){
            abort (422, 'Tarefa não pertece a equipe certa');
        }
        if($tarefa->status === "concluida"){
            abort(422, 'Não se pode inserir subtarefa em tarefa concluida');
        }
        $data['user_id'] = $usuario->id; 
        return Sub::create($data);
    }
}