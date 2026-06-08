<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjetoRequest;
use App\Services\ProjetoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ProjetoController extends Controller
{
    protected $projetoService;

    public function __construct(ProjetoService $projetoService)
    {
        $this->projetoService = $projetoService;
    }

    public function index(): JsonResponse
    {
        $projetos = $this->projetoService->listarPorUsuario(Auth::id());
        return response()->json($projetos);
    }

    public function store(ProjetoRequest $request): JsonResponse
    {
        $projeto = $this->projetoService->criar($request->validated(), Auth::id());
        return response()->json($projeto, 201);
    }

    public function show($id): JsonResponse
    {
        $projeto = $this->projetoService->buscarPorId($id, Auth::id());
        return response()->json($projeto->load('tarefas'));
    }

    public function update(ProjetoRequest $request, $id): JsonResponse
    {
        $projeto = $this->projetoService->atualizar($id, $request->validated(), Auth::id());
        return response()->json($projeto);
    }

    public function destroy($id): JsonResponse
    {
        $this->projetoService->deletar($id, Auth::id());
        return response()->json(null, 204);
    }
}