<?php

namespace App\Http\Controllers;

use App\Services\EmpresaService;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    private EmpresaService $services;
    public function __construct(EmpresaService $services)
    {
        $this->services = $services;
    }
    public function listarAtivo()
    {
        $empresas = $this->services->listarAtivo();
        return view('dashboard.empresas', compact('empresas'));
    }


    public function listarDesativados()
    {
        return response()->json($this->services->listarDesativados());
    }

    
    public function createEmpresa(Request $request)
    {
        $this->services->createEmpresa($request->all());
        return redirect('/Brasil_moduloB/dashboard');
    }

  
    public function FindById(string $id)
    {
        return response()->json($this->services->FindById($id));
    }

    public function desativarEmpresa(string $id)
    {
        return response()->json($this->services->desativarEmpresa($id));
    }


    public function updateEmpresa(Request $request, string $id)
    {
        return response()->json($this->services->update($id, $request->all()));
    }

   
}
