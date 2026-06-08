<?php

namespace App\Http\Controllers;
use  App\Http\FormRequests\Func\BiblioStoreRequest;
use  App\Http\FormRequests\Func\BiblioUpdateRequest;

use App\Services\BiblioService;
use Illuminate\Http\Request;

class BibioController extends Controller
{
    private BiblioService $services;
    public function __construct(BiblioService $services){
        $this->services = $services;
    }
          public function index()
    {
        return response()->json($this->services->getAll());
    }

    
    public function store(BiblioStoreRequest $request)
    {
        return response()->json($this->services->create($request->validated()),201);
    }

   
    public function show( $id)
    {
        return response()->json($this->services->getById($id));
    }

    
    public function update(BiblioUpdateRequest $request, string $id)
    {
        return response()->json($this->services->update($id,$request->validated()));
    }

    
    public function destroy( $id)
    {
        return response()->json($this->services->delete($id));
    }
    
}
