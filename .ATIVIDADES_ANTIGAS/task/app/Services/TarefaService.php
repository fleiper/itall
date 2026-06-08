<?php

namespace App\Services;

use App\Models\Tarefa;
use App\Models\User;
use App\Enums\Status;

class TarefaService
{
    public function listarDoUsuario(User $user)
    {
        return Tarefa::where('user_id', $user->id)->get();
    }

    public function criar(array $data, User $user): Tarefa
    {
        return Tarefa::create([
            'titulo' => $data['titulo'],
            'descricao' => $data['descricao'] ?? null,
            'status' => $data['status'] ?? Status::PENDENTE,
            'user_id' => $user->id,
        ]);
    }

    public function atualizar(Tarefa $tarefa, array $data): Tarefa
    {
        $tarefa->update([
            'titulo' => $data['titulo'] ?? $tarefa->titulo,
            'descricao' => $data['descricao'] ?? $tarefa->descricao,
            'status' => $data['status'] ?? $tarefa->status,
        ]);

        return $tarefa->fresh();
    }

    public function deletar(Tarefa $tarefa): void
    {
        $tarefa->delete();
    }
}