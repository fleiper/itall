<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\ProdutoRequest;
use App\Services\ProdutoService;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{

    private ProdutoService $services;
    public function __construct(ProdutoService $services)
    {
        $this->services = $services;
    }
 
    public function listarAtivo()
    {
        $produtos = $this->services->listarAtivo();
        return view('dashboard.produtos', compact('produtos'));;
    }


    public function listarDesativados()
    {
        return response()->json($this->services->listarDesativados());
    }


    public function createProduto(ProdutoRequest $request)
    {
        return response()->json($this->services->createProduto($request->validated()));
    }


    public function FindProdutoById(string $gtin)
    {
        return response()->json($this->services->FindProdutoById($gtin));
    }


    public function ocultarProduto(string $id)
    {
        return response()->json($this->services->ocultarProduto($id));
    }


    public function deletarProdutoOculto(string $id)
    {
        return response()->json($this->services->deletarProdutoOculto($id));
    }

    //CONTROLLER QUE EU ESQUEÇO
    public function bulks(Request $request)
    {
        return response()->json($this->services->bulks($request->gtins));
    }
    public function filtro(Request $request)
    {
        return response()->json($this->services->Filtro(['query' => $request->query('query')]));
    }
}
