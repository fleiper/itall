<?php

namespace App\Services;

use App\Models\Projeto;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProjetoService
{
    public function listarPorUsuario($usuarioId)
    {
        return Projeto::where('usuario_id', $usuarioId)->get();
    }

    public function buscarPorId($id, $usuarioId)
    {
        $projeto = Projeto::find($id);
        if (!$projeto) {
            throw new NotFoundHttpException('Projeto não encontrado');
        }
        if ($projeto->usuario_id !== $usuarioId) {
            throw new AuthorizationException('Acesso negado');
        }
        return $projeto;
    }

    public function criar(array $dados, $usuarioId)
    {
        $dados['usuario_id'] = $usuarioId;
        return Projeto::create($dados);
    }

    public function atualizar($id, array $dados, $usuarioId)
    {
        $projeto = $this->buscarPorId($id, $usuarioId);
        $projeto->update($dados);
        return $projeto;
    }

    public function deletar($id, $usuarioId)
    {
        $projeto = $this->buscarPorId($id, $usuarioId);
        $projeto->delete();
    }
}