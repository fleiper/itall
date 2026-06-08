<?php

namespace App\Http\Controllers;

use App\Services\TarefaService;
use Exception;
use Illuminate\Http\Request;

class TarefasController extends Controller
{
    private TarefaService $services;

    public function __construct(TarefaService $services)
    {
        $this->services = $services;
    }
    public function index()
    {
        $tarefas = $this->services->listar();
        return response()->json($tarefas);
    }

    public function show($id)
    {
        $tarefa = $this->services->find($id);
        return response()->json($tarefa);
    }
    public function store(Request $request)
    {
        try {
            $tarefa = $this->services->create($request->all());
            return response()->json($tarefa, 201);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $tarefa = $this->services->update($id, $request->all());

            if (!$tarefa) {
                return response()->json(['message' => 'tarefa não encontrada'], 404);
            }
            return response()->json($tarefa);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function destroy(string $id)
    {
        $tarefa = $this->services->find($id);
        if (!$tarefa) {
            return response()->json(['message' => "tarefa não encontrada"], 404);
        }
        $this->services->delete($id);
        return response()->json([], 204);
    }
}
