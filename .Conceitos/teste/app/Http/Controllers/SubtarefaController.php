<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SubtarefaService;
class SubtarefaController extends Controller
{
    private SubtarefaService $services;
    public function __construct(SubtarefaService $services)
    {
        $this->services = $services;
    }
    
    public function store(Request $request)
    {
        return response()->json($this->services->create($request->all()));
    }

   
    public function show(string $id)
    {
        return response()->json($this->services->find($id));
    }

   
    public function update(Request $request, string $id)
    {
        return response ()->json($this->services->update($id,$request->all()));
    }

  
    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
}
