<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    public function index(): JsonResponse
    {
        $tasks = $this->taskService->getUserTasks(Auth::guard('api')->user());

        return response()->json([
            'message' => 'Lista de tasks do usuário autenticado',
            'data' => TaskResource::collection($tasks),
        ], 200);
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $this->authorize('create', Task::class);

        $task = $this->taskService->createTask(
            $request->validated(),
            Auth::guard('api')->user()
        );

        return response()->json([
            'message' => 'Task criada com sucesso',
            'data' => new TaskResource($task),
        ], 201);
    }

    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $task->load(['project', 'responsible', 'creator', 'subtasks'])
             ->loadCount('subtasks');

        return response()->json([
            'message' => 'Task encontrada',
            'data' => new TaskResource($task),
        ], 200);
    }

    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $updatedTask = $this->taskService->updateTask(
            $task,
            $request->validated(),
            Auth::guard('api')->user()
        );

        return response()->json([
            'message' => 'Task atualizada com sucesso',
            'data' => new TaskResource($updatedTask),
        ], 200);
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->deleteTask($task);

        return response()->json([
            'message' => 'Task deletada com sucesso',
        ], 200);
    }
}