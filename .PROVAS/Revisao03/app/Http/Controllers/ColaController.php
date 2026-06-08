<?php

namespace App\Http\Controllers;
use App\Http\FormRequests\Cola\ColaStoreRequest;
use App\Http\FormRequests\Cola\ColaUpdateRequest;
use App\Http\FormRequests\Cola\ColeUpdateRequest;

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
        return response()->json($this->services->getAll());
    }
     public function show(string $id)
    {
        return response()->json($this->services->getById($id));
    }
   
    public function store(ColaStoreRequest $request)
    {
        return response()->json($this->services->create($request->validated()));
    }

    public function update(ColaUpdateRequest $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }

   
    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
}
