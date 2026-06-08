<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Http\FormRequest\Ordem\OrdemStoreRequest;
use Illuminate\Foundation\Http\FormRequest\Ordem\OrdemUpdateRequest;
use App\Services\OrdemService;
use Illuminate\Http\Request;
use App\Models\Ordem;
class OrdemController extends Controller
{
    private OrdemService $services;
    public function __construct(OrdemService $services){
        $this->services = $services;
    }
   
    public function index()
    {
        return response()->json($this->services->getAll());
    }

   

    public function store(OrdemOrdemStoreRequest $request)
    {
        return response()->json($this->services->create($request->validated()));
    }

    public function show(string $id)
    {
        return response()->json($this->services->getById($id));
    }

    
    public function update(OrdemUpdateRequest $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }

    
    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
}
