<?php

namespace App\Http\Controllers;

use App\Http\Requests\Subtask\StoreSubtaskRequest;
use App\Http\Requests\Subtask\UpdateSubtaskRequest;
use App\Http\Resources\SubtaskResource;
use App\Models\Subtask;
use App\Services\SubtaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class SubtaskController extends Controller
{
    public function __construct(
        private SubtaskService $subtaskService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Subtask::class);

        $subtasks = $this->subtaskService->listForUser((int) Auth::id());

        return SubtaskResource::collection($subtasks);
    }

   public function store(StoreSubtaskRequest $request): SubtaskResource
{
    dd('DEBUG CONTROLLER 1 - entrou no store do controller');

    $this->authorize('create', Subtask::class);

    $subtask = $this->subtaskService->store(
        $request->validated(),
        (int) Auth::id()
    );

    return new SubtaskResource($subtask->load([
        'task',
        'creator',
        'responsible',
    ]));
}

    public function show(Subtask $subtask): SubtaskResource
    {
        $this->authorize('view', $subtask);

        $subtask = $this->subtaskService->show($subtask);

        return new SubtaskResource($subtask);
    }

    public function update(UpdateSubtaskRequest $request, Subtask $subtask): SubtaskResource
    {
        $this->authorize('update', $subtask);

        $subtask = $this->subtaskService->update($subtask, $request->validated());

        return new SubtaskResource($subtask->load([
            'task',
            'creator',
            'responsible',
        ]));
    }

    public function destroy(Subtask $subtask): JsonResponse
    {
        $this->authorize('delete', $subtask);

        $this->subtaskService->destroy($subtask);

        return response()->json([
            'message' => 'Subtarefa removida com sucesso.',
        ], 200);
    }
}