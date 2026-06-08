<?php

namespace App\Http\Controllers;

use App\Http\FormRequests\Sub\Store;
use App\Http\FormRequests\Sub\Update;
use App\Services\SubtarefaService;
use Illuminate\Http\Request;

class SubController extends Controller
{
    private SubtarefaService $services;
    public function __construct(SubtarefaService $services)
    {
        $this->services = $services;
    }

    public function store(Store $request)
    {
        return response()->json($this->services->create($request->validated()));
    }


    public function show(string $id)
    {
        return response()->json($this->services->find($id));
    }

   
    public function update(Update $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }

   
    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
}
