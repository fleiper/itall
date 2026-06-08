<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubtarefaRequest;
use App\Services\SubtarefaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SubtarefaController extends Controller
{
    protected $subtarefaService;

    public function __construct(SubtarefaService $subtarefaService)
    {
        $this->subtarefaService = $subtarefaService;
    }

    public function store(SubtarefaRequest $request): JsonResponse
    {
        $subtarefa = $this->subtarefaService->criar($request->validated(), Auth::id());
        return response()->json($subtarefa, 201);
    }

    public function show($id): JsonResponse
    {
        $subtarefa = $this->subtarefaService->buscarPorId($id, Auth::id());
        return response()->json($subtarefa);
    }

    public function update(SubtarefaRequest $request, $id): JsonResponse
    {
        $subtarefa = $this->subtarefaService->atualizar($id, $request->validated(), Auth::id());
        return response()->json($subtarefa);
    }

    public function destroy($id): JsonResponse
    {
        $this->subtarefaService->deletar($id, Auth::id());
        return response()->json(null, 204);
    }
}