<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ColaService;
use App\Http\FormRequests\Cola\ColaStoreRequests;
use App\Http\FormRequests\Cola\ColaUpdateRequests;
class ColaController extends Controller
{
   private ColaService $services;
   public function __construct(ColaService $services){
    $this->services = $services;
   }
    public function index()
    {
        return response()->json($this->services->getAll());
    }

  
    public function store(ColaStoreRequests $request)
    {
        return response()->json($this->services->create($request->validated()));
    }

    public function show(string $id)
    {
        return response()->json($this->services->getById($id));
    }

   
    public function update(ColaUpdateRequests $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }

    
    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }


}

