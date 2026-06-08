<?php

namespace App\Services;

use App\Models\Atendimento;
use Illuminate\Database\Eloquent\Collection;
use Tymon\JWTAuth\JWTGuard;
class AtendiService{

    public function guard(): JWTGuard{
        return auth()->guard('api');
    }
    public function all(): Collection{
        return Atendimento::where('user_id', $this->guard()->id())->get();
    }
    public function find(int $id): Atendimento{
        $atendi = Atendimento::findOrFail($id);
        if($atendi->user_id !== $this->guard()->id()){
            abort(403);
        }
        return $atendi;
    }
    public function create(array $data): Atendimento{
        $data['user_id'] = $this->guard()->id();
        return Atendimento::create($data);
    }
    public function update(int $id, array $data): Atendimento{
        $update = Atendimento::findOrFail($id);
        if($update->user_id !== $this->guard()->id()){
            abort(403);
        } 
        $update->update($data);
        return $update;
    }
    public function delete(int $id): void{
        $delete = Atendimento::findOrFail($id);
        if($delete->user_id !== $this->guard()->id()){
            abort(403);
        }
        $delete->delete();
    }
}