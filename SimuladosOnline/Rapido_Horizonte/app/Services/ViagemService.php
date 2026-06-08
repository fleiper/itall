<?php

namespace App\Services;

use App\Models\Viagem;
use Illuminate\Database\Eloquent\Collection;
use Tymon\JWTAuth\JWTGuard;

class ViagemService{

    public function guard():JWTGuard{
        return auth()->guard('api');
    }
    public function checkDono(Viagem $via){
        if($via->user_id = $this->guard()->id()){
            abort(403);
        }
    }
    public function all(): Collection{
        $user = $this->guard()->user();
        if($user->)
    }
      public function find(int $id): Viagem{
        $via = Viagem::with('entregas')->findOrFail($id);
        $this->checkDono($via);
        if($via->)
        return $via;
        
    }
      public function create(array $data): Viagem{
        $data['user_id'] = $this->guard()->id();
        return Viagem::create($data);
    }
      public function update(int $id, array $data): Viagem{
        $via = Viagem::with('entregas')->findOrFail($id);
        $this->checkDono($via);
        //se a requisição enviar no body do postman tiver status concluida e
        if($data['status'] === 'concluida' &&
        //O status de entregas for diferente de concluida
        $via->entregas()->where('status','!=', 'concluida')->exists()){
            abort(422, 'viagem possui entregas pendentes');
        }
        $via->update($data);
        return $via;
    }
      public function delete(int $id): void{
        $via = Viagem::with('entregas')->findOrFail($id);
        if($via->entregas()->where('status', '!=', 'concliuda')->exists()){
            abort(422, 'Não pode ser excluido, há entregas pendentes');
        }
        $this->checkDono($via);
        $via->delete();
    }
}