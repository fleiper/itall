<?php

namespace App\Services;

use App\Models\Tarefa;
use App\Models\Projeto;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TarefaService
{
    public function listarPorUsuario($usuarioId)
    {
        return Tarefa::whereHas('projeto', function($query) use ($usuarioId) {
            $query->where('usuario_id', $usuarioId);
        })->get();
    }

    public function buscarPorId($id, $usuarioId)
    {
        $tarefa = Tarefa::find($id);
        if (!$tarefa) {
            throw new NotFoundHttpException('Tarefa não encontrada');
        }
        if ($tarefa->projeto->usuario_id !== $usuarioId) {
            throw new AuthorizationException('Acesso negado');
        }
        return $tarefa;
    }

    public function criar(array $dados, $usuarioId)
    {
        $projeto = Projeto::find($dados['projeto_id']);
        if (!$projeto) {
            throw new NotFoundHttpException('Projeto relacionado não encontrado');
        }
        if ($projeto->usuario_id !== $usuarioId) {
            throw new AuthorizationException('Acesso negado ao projeto informado');
        }
        return Tarefa::create($dados);
    }

    public function atualizar($id, array $dados, $usuarioId)
    {
        $tarefa = $this->buscarPorId($id, $usuarioId);
        
        $projeto = Projeto::find($dados['projeto_id']);
        if (!$projeto) {
            throw new NotFoundHttpException('Projeto relacionado não encontrado');
        }
        if ($projeto->usuario_id !== $usuarioId) {
            throw new AuthorizationException('Acesso negado ao projeto informado');
        }

        $tarefa->update($dados);
        return $tarefa;
    }

    public function deletar($id, $usuarioId)
    {
        $tarefa = $this->buscarPorId($id, $usuarioId);
        $tarefa->delete();
    }
}