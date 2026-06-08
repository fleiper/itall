<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OrdemService;
class OrdemController extends Controller
{
   private OrdemService $services;
   public function __construct(OrdemService $services){
    $this->services = $services;
   }
    public function index()
    {
        return response()->json($this->services->listAll());
    }

    public function store(Request $request)
    {
        return response()->json($this->services->create($request->all()),201);
    }

    
    public function show(string $id)
    {
        return response()->json($this->services->listarById($id));
    }

    public function update(Request $request, string $id)
    {
        return response()->json($this->services->update($id, $request->all()));
    }

       public function destroy(string $id)
    {
        return response()->json($this->services->delete($id),204);
        
    }
}
