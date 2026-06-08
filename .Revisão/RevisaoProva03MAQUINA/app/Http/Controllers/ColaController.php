<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ColaService;
class ColaController extends Controller
{
    private ColaService $services;
    public function __construct(ColaService $services){
        $this->services = $services;
    }
    
    public function index()
    {
        return response()->json($this->services->listAll());
    }

     public function show(string $id)
    {
        return response()->json($this->services->listById($id));
    }
   
    public function store(Request $request)
    {
        return response()->json($this->services->create($request->all()),201);
    }

    public function update(Request $request, $id)
    {
        return response()->json($this->services->update($id, $request->all()));
    }

   
    public function destroy(int $id)
    {
        return response()->json($this->services->delete($id),204);
    }
}
