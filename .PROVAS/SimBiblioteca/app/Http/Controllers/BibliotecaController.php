<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Livro\LivroStoreRequest;
use App\Http\FormRequest\Livro\LivroUpdateRequest;
use App\Services\BibliotecarioService;


class BibliotecaController extends Controller
{
    private BibliotecarioService $services;
    public function __construct(BibliotecarioService $services){
        $this->services = $services;
    }
   
    public function index()
    {
        return response()->json($this->services->getAll());
    }

    
    public function store(LivroStoreRequest $request)
    {
        return response()->json($this->services->create($request->validated()),201);
    }

   
    public function show(string $id)
    {
        return response()->json($this->services->findById($id));
    }

       public function update(LivroUpdateRequest $request, string $id)
    {
        return response()->json($this->services->update($id,$request->validated()));
    }

    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
    
}




    
