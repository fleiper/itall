<?php

namespace App\Http\Controllers;

use App\Http\Requests\Subtask\StoreSubtaskRequest;
use App\Http\Requests\Subtask\UpdateSubtaskRequest;
use App\Http\Resources\SubtaskResource;
use App\Models\Subtask;
use App\Services\SubtaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SubtaskController extends Controller
{
    public function __construct(
        protected SubtaskService $subtaskService
    ) {}

    public function index(): JsonResponse
    {
        $subtasks = $this->subtaskService->getUserSubtasks(Auth::guard('api')->user());

        return response()->json([
            'message' => 'Lista de subtarefas do usuário autenticado',
            'data' => SubtaskResource::collection($subtasks),
        ], 200);
    }

    public function store(StoreSubtaskRequest $request): JsonResponse
    {
        $this->authorize('create', Subtask::class);

        $subtask = $this->subtaskService->createSubtask(
            $request->validated(),
            Auth::guard('api')->user()
        );

        return response()->json([
            'message' => 'Subtarefa criada com sucesso',
            'data' => new SubtaskResource($subtask),
        ], 201);
    }

    public function show(Subtask $subtask): JsonResponse
    {
        $this->authorize('view', $subtask);

        $subtask->load(['task.project', 'responsible', 'creator']);

        return response()->json([
            'message' => 'Subtarefa encontrada',
            'data' => new SubtaskResource($subtask),
        ], 200);
    }

    public function update(UpdateSubtaskRequest $request, Subtask $subtask): JsonResponse
    {
        $this->authorize('update', $subtask);

        $updatedSubtask = $this->subtaskService->updateSubtask(
            $subtask,
            $request->validated()
        );

        return response()->json([
            'message' => 'Subtarefa atualizada com sucesso',
            'data' => new SubtaskResource($updatedSubtask),
        ], 200);
    }

    public function destroy(Subtask $subtask): JsonResponse
    {
        $this->authorize('delete', $subtask);

        $this->subtaskService->deleteSubtask($subtask);

        return response()->json([
            'message' => 'Subtarefa deletada com sucesso',
        ], 200);
    }
}