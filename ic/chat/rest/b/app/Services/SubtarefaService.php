<?php

namespace App\Services;

use App\Models\Subtarefa;
use App\Models\Tarefa;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SubtarefaService
{
    public function buscarPorId($id, $usuarioId)
    {
        $subtarefa = Subtarefa::find($id);
        if (!$subtarefa) {
            throw new NotFoundHttpException('Subtarefa não encontrada');
        }
        if ($subtarefa->tarefa->projeto->usuario_id !== $usuarioId) {
            throw new AuthorizationException('Acesso negado');
        }
        return $subtarefa;
    }

    public function criar(array $dados, $usuarioId)
    {
        $tarefa = Tarefa::find($dados['tarefa_id']);
        if (!$tarefa) {
            throw new NotFoundHttpException('Tarefa relacionada não encontrada');
        }
        if ($tarefa->projeto->usuario_id !== $usuarioId) {
            throw new AuthorizationException('Acesso negado à tarefa informada');
        }
        return Subtarefa::create($dados);
    }

    public function atualizar($id, array $dados, $usuarioId)
    {
        $subtarefa = $this->buscarPorId($id, $usuarioId);
        
        $tarefa = Tarefa::find($dados['tarefa_id']);
        if (!$tarefa) {
            throw new NotFoundHttpException('Tarefa relacionada não encontrada');
        }
        if ($tarefa->projeto->usuario_id !== $usuarioId) {
            throw new AuthorizationException('Acesso negado à tarefa informada');
        }

        $subtarefa->update($dados);
        return $subtarefa;
    }

    public function deletar($id, $usuarioId)
    {
        $subtarefa = $this->buscarPorId($id, $usuarioId);
        $subtarefa->delete();
    }
}