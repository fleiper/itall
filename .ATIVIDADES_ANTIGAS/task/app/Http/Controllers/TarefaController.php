<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarefa;
use App\Services\TarefaService;
use App\Enums\Status;

class TarefaController extends Controller
{
    protected TarefaService $tarefaService;

    public function __construct(TarefaService $tarefaService)
    {
        $this->tarefaService = $tarefaService;
    }

    public function index()
    {
        $tarefas = $this->tarefaService->listarDoUsuario(auth('api')->user());

        return response()->json([
            'message' => 'Lista de tarefas do usuário autenticado',
            'data' => $tarefas
        ], 200);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Tarefa::class);

        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'status' => 'nullable|in:pendente,em_andamento,concluido'
        ]);

        $tarefa = $this->tarefaService->criar($data, auth('api')->user());

        return response()->json([
            'message' => 'Tarefa criada com sucesso',
            'data' => $tarefa
        ], 201);
    }

    public function show(Tarefa $tarefa)
    {
        $this->authorize('view', $tarefa);

        return response()->json([
            'message' => 'Tarefa encontrada',
            'data' => $tarefa
        ], 200);
    }

    public function update(Request $request, Tarefa $tarefa)
    {
        $this->authorize('update', $tarefa);

        $data = $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'descricao' => 'nullable|string',
            'status' => 'sometimes|required|in:pendente,em_andamento,concluido'
        ]);

        $tarefaAtualizada = $this->tarefaService->atualizar($tarefa, $data);

        return response()->json([
            'message' => 'Tarefa atualizada com sucesso',
            'data' => $tarefaAtualizada
        ], 200);
    }

    public function destroy(Tarefa $tarefa)
    {
        $this->authorize('delete', $tarefa);

        $this->tarefaService->deletar($tarefa);

        return response()->json([
            'message' => 'Tarefa deletada com sucesso'
        ], 200);
    }
}