<?php

namespace App\Http\Controllers;
use App\Http\FormRequests\Livro\LivroStoreRequests;
use App\Http\FormRequests\Livro\LivroUpdateRequests;

use App\Services\LivroService;
class LivroController extends Controller
{
    private LivroService $services;
    public function __construct(LivroService $services){
        $this->services = $services;
    }
          public function index()
    {
        return response()->json($this->services->getAll());
    }

    
    public function store(LivroStoreRequests $request)
    {
        return response()->json($this->services->create($request->validated()),201);
    }

   
    public function show($id)
    {
        return response()->json($this->services->getById($id));
    }

    
    public function update(LivroUpdateRequests $request, string $id)
    {
        return response()->json($this->services->update($id,$request->validated()));
    }

    
    public function destroy( $id)
    {
        return response()->json($this->services->delete($id));
    }
     public function tudo( int $bibliotecario_id) 
    {
        return response()->json($this->services->GetLivros($bibliotecario_id));
    }
}
