<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Task\Store;
use App\Http\FormRequest\Task\Update;
use App\Http\Resources\TarefaCollection;
use App\Http\Resources\TarefaResource;
use App\Services\TarefasService;
use Illuminate\Http\Request;

class TarefasController extends Controller
{
    private TarefasService $services;
    public function __construct(TarefasService $services)
    {
        $this->services = $services;
    }
    public function index(Request $request)
    {
        $tarefas = $this->services->all($request->all());

        return new TarefaCollection(
            TarefaResource::collection($tarefas)
        );
    }

    public function store(Store $request)
    {
        return response()->json($this->services->create($request->validated()));
    }


    public function show(string $id)
    {
        $tarefa = $this->services->find($id);

        return new TarefaResource($tarefa);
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
