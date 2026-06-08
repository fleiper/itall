<?php

namespace App\Repositories;

use App\Models\Historico;

class HistoricoRepository
{
    public function salvar(string $expressao, string $resultado): Historico
    {
        return Historico::create([
            'expressao' => $expressao,
            'resultado' => $resultado
        ]);
    }

    public function listar()
    {
        return Historico::orderBy('created_at', 'desc')->get();
    }
}