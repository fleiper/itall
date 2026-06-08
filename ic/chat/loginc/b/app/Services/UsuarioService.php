<?php

namespace App\Services;

use App\Repositories\UsuarioRepository;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class UsuarioService
{
   

    public function __construct(
        private UsuarioRepository $usuarioRepository
    ) {}

    public function cadastrar(array $dados)
    {
        $usuarioExistente = $this->usuarioRepository
            ->buscarPorEmail($dados['email']);

        if ($usuarioExistente) {
            throw new ConflictHttpException(
                'Email já cadastrado'
            );
        }

        return $this->usuarioRepository->criar([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'senha_hash' => Hash::make($dados['senha'])
        ]);
    }
}