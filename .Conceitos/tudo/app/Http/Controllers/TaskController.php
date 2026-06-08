<?php

namespace App\Http\Controllers;

use App\Http\FormRequests\Task\Index;
use App\Http\FormRequests\Task\Store;
use App\Http\FormRequests\Task\Update;
use App\Services\TarefaService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private TarefaService $services;
    public function __construct(TarefaService $services)
    {
        $this->services = $services;
    }
    public function index(Index $request)
    {
        return response()->json($this->services->all($request->validated()));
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
