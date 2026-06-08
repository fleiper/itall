<?php

namespace App\Services;

use App\Repositories\UsuarioRepository;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioService
{
    protected UsuarioRepository $repository;

    public function __construct(UsuarioRepository $repository)
    {
        $this->repository = $repository;
    }

    public function registrar(array $dados): Usuario
    {
        $dados['senha_hash'] = Hash::make($dados['senha']);
        return $this->repository->create($dados);
    }
}