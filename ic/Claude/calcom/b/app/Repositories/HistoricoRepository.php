<?php

namespace App\Repositories;

use App\Models\Historico;
use Illuminate\Database\Eloquent\Collection;

/**
 * Isola o acesso ao banco da camada de negócio.
 * Controller e Service nunca chamam Eloquent diretamente.
 */
class HistoricoRepository
{
    /**
     * Persiste um cálculo no banco.
     *
     * @param  string $expressao Expressão avaliada
     * @param  string $resultado Resultado ou mensagem de erro
     * @return Historico         Registro criado
     */
    public function salvar(string $expressao, string $resultado): Historico
    {
        return Historico::create([
            'expressao' => $expressao,
            'resultado' => $resultado,
        ]);
    }

    /**
     * Retorna todo o histórico, do mais recente ao mais antigo.
     *
     * @return Collection
     */
    public function listarTodos(): Collection
    {
        return Historico::orderByDesc('criado_em')->get();
    }
}