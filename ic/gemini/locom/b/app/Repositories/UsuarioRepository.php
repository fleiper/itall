<?php

namespace App\Repositories;

use App\Models\Usuario;

class UsuarioRepository
{
    public function create(array $data): Usuario
    {
        return Usuario::create([
            'nome' => $data['nome'],
            'email' => $data['email'],
            'senha_hash' => $data['senha_hash']
        ]);
    }

    public function findByEmail(string $email): ?Usuario
    {
        return Usuario::where('email', $email)->first();
    }
}