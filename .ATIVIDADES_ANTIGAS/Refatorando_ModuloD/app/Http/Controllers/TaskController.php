<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $taskService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Task::class);

        $tasks = $this->taskService->listForUser((int) $request->user()->id);

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request): TaskResource
    {
        $this->authorize('create', Task::class);

        $task = $this->taskService->store(
            $request->validated(),
            (int) $request->user()->id
        );

        return new TaskResource($task->load([
            'project',
            'creator',
            'responsible',
            'subtasks',
        ]));
    }

    public function show(Task $task): TaskResource
    {
        $this->authorize('view', $task);

        $task = $this->taskService->show($task);

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $this->authorize('update', $task);

        $task = $this->taskService->update($task, $request->validated());

        return new TaskResource($task->load([
            'project',
            'creator',
            'responsible',
            'subtasks',
        ]));
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->destroy($task);

        return response()->json([
            'message' => 'Tarefa removida com sucesso.',
        ], 200);
    }
}