<?php

namespace App\Repositories;

use App\Models\Usuario;

class UsuarioRepository
{
    public function criar(array $dados): Usuario
    {
        return Usuario::create($dados);
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        return Usuario::where('email', $email)->first();
    }

    public function buscarPorId(int $id): ?Usuario
    {
        return Usuario::find($id);
    }
}