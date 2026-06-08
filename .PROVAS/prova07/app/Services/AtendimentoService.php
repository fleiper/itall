<?php

namespace App\Services;

use Exception;
use Tymon\JWTAuth\JWTGuard;
use App\Models\Atendimento;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class AtendimentoService
{
    public function guard(): JWTGuard {
        return auth()->guard('api');
    }

    public function all(): Collection {
        return Atendimento::where('user_id', $this->guard()->id())->get(); //esqueci o ->get();
    }
    public function find(int $id): Atendimento {
        $find = Atendimento::findOrFail($id); //era id, coloquei this->guard()->user()
        if($find->user_id !== $this->guard()->id()){
            abort(403);
        }
        return $find; //retorna find | coloquei: this->guard()->user()
    }

    public function create(array $data): Atendimento {
        
        $data['user_id'] = $this->guard()->id();
        return Atendimento::create($data);
        return $fresh->fresh();
    }

    public function update(int $id, array $data): Atendimento {
        $update = Atendimento::findOrFail($id); //MOTIVO DO ERRO: $delete = Atendimento::findOrFail($this->guard()->id());

        if($update->user_id !== $this->guard()->id()){
            abort(403);
        }
        $update->update($data);
        return $update;

    }

    public function delete(int $id): void {
        $delete = Atendimento::findOrFail($id); //MOTIVO DO ERRO: $delete = Atendimento::findOrFail($this->guard()->id());
        if($delete->user_id !== $this->guard()->id()){
            abort(403);
        }
        $delete->delete();
    }
}
