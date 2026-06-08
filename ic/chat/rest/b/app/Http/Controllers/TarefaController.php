<?php

namespace App\Http\Controllers;

use App\Http\Requests\TarefaRequest;
use App\Services\TarefaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TarefaController extends Controller
{
    protected $tarefaService;

    public function __construct(TarefaService $tarefaService)
    {
        $this->tarefaService = $tarefaService;
    }

    public function index(): JsonResponse
    {
        $tarefas = $this->tarefaService->listarPorUsuario(Auth::id());
        return response()->json($tarefas);
    }

    public function store(TarefaRequest $request): JsonResponse
    {
        $tarefa = $this->tarefaService->criar($request->validated(), Auth::id());
        return response()->json($tarefa, 201);
    }

    public function show($id): JsonResponse
    {
        $tarefa = $this->tarefaService->buscarPorId($id, Auth::id());
        return response()->json($tarefa->load('subtarefas'));
    }

    public function update(TarefaRequest $request, $id): JsonResponse
    {
        $tarefa = $this->tarefaService->atualizar($id, $request->validated(), Auth::id());
        return response()->json($tarefa);
    }

    public function destroy($id): JsonResponse
    {
        $this->tarefaService->deletar($id, Auth::id());
        return response()->json(null, 204);
    }
}