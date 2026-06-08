<?php

namespace App\Services;

use App\Models\Produto;

class ProdutoService
{
    public function listarAtivo()
    {
        return Produto::where('oculto', false)->get();
    }
    public function listarDesativados()
    {
        return Produto::where('oculto', true)->get();
    }

    //ESQUECI QUE ERA BUSCAR POR GTIN, FIZ BUSCAR POR ID E FIZ SER A ULTIMA VALIDAÇÃO
    public function FindProdutoById(string $gtin)
    {
        return Produto::where('gtin', $gtin)->where('oculto', false)->with('empresa')->firstOrFail();
    }
    public function ocultarProduto(int $id)
    {
        $produto = Produto::findOrFail($id);
        $produto->oculto = true;
        $produto->save();
    }
    public function deletarProdutoOculto(int $id)
    {
        $produto = Produto::where('oculto', true)->findOrFail($id);
        $produto->delete();
        return ['message' => 'Produto deletado com sucesso'];
    }
    public function createProduto(array $data)
    {
        return Produto::create($data);
    }

    //ACHAR POR KEY-WORD, AINDA ESQUEÇO COMO MONTAR A SERVICE
    public function Filtro(array $filtros = [])
    {
        return Produto::with('empresa')->where('oculto', true)->filtragem($filtros)->paginate(10);
    }

    //ENTENDO A LOGICA, PRECISO LEMBRAR DE COMO A MONTA
    public function bulks(string $escritoCertoErrado)
    {
        $gtins = explode("\n", $escritoCertoErrado);
        $resultados = [];
        foreach ($gtins as $linha) {
            $linha = trim($linha);
            $produto = Produto::where('gtin', $linha)->first();
            $resultados[] = [
                'gtin' => $linha,
                'exists' => !!$produto
            ];
        }
        return $resultados;
    }
}
