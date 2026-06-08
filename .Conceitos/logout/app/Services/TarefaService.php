<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Collection;
use Tymon\JWTAuth\JWTGuard;
use App\Models\Tarefa;

class TarefaService
{

    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function all(): Collection
    {
        return Tarefa::where('user_id', $this->guard()->id())->get();
    }
    public function find(int $id): Tarefa
    {
        $tarefa = Tarefa::findOrFail($id);
        if ($tarefa->user_id !== $this->guard()->id()) {
            abort(403);
        }
        return $tarefa;
    }
    public function create(array $data): Tarefa
    {
        $data['user_id'] = $this->guard()->id();
        return Tarefa::create($data);
    }
    public function update(int $id, array $data): Tarefa
    {
        $Tarefa = Tarefa::findOrFail($id);
        if ($Tarefa->user_id !== $this->guard()->id()) {
            abort(403);
        }
        $Tarefa->update($data);
        return $Tarefa;
    }
    public function delete(int $id): void
    {
        $Tarefa = Tarefa::findOrFail($id);
        if ($Tarefa->user_id !== $this->guard()->id()) {
            abort(403);
        }
        $Tarefa->delete();
    }
}
