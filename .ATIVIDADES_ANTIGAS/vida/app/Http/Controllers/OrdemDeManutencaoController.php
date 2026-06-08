<?php

namespace App\Http\Controllers;

use App\Models\OrdemDeManutencao;
use Illuminate\Http\Request;

class OrdemDeManutencaoController extends Controller
{
    //construtor
    public    function    __construct(
        protected    OrdemDeManutencao    $ordem_de_manutencao
    ) {}
    //controller para listar tudo
    public function index() {
        $ordem = OrdemDeManutencao::get('id');
        return $ordem;
    }

    //postar dados no banco
    public function store(Request $request)
    {
        $data = [
            $equipamento = $request->equipamento,
            $descricao = $request->descricao,
            $status = $request->Status::class
        ];
        return $data;
    }

    //trazer especifico pelo ID
    public    function    show(string    $id)
    {
        return [
            'ordem' => $this->ordem_de_manutencao->findOrdem($id)
        ];
    }


    //atualizar dados do banco (por id)
    public function update(Request $request, string $id)
    {
          $ups = [
            $equipamento = $request->equipamento,
            $descricao = $request->descricao,
            $status = $request->Status::class
        ];
        return $ups;
    }

    //deletar dado do banco (por id)
    public function destroy(string $id) {}
}
