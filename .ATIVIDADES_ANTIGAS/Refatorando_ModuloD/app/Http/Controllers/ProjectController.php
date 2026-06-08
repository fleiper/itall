<?php

namespace App\Http\Controllers;

use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function __construct(
        private ProjectService $projectService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Project::class);
        $projects = $this->projectService->listForUser((int) $request->user()->id);
        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request): ProjectResource
    {
        $this->authorize('create', Project::class);

        $project = $this->projectService->store(
            $request->validated(),
            (int) $request->user()->id
        );

        return new ProjectResource($project->load([
            'creator',
            'members',
            'tasks',
        ]));
    }

    public function show(Project $project): ProjectResource
    {
        $this->authorize('view', $project);

        $project = $this->projectService->show($project);

        return new ProjectResource($project);
    }

    public function update(UpdateProjectRequest $request, Project $project): ProjectResource
    {
        $this->authorize('update', $project);

        $project = $this->projectService->update($project, $request->validated());

        return new ProjectResource($project->load([
            'creator',
            'members',
            'tasks',
        ]));
    }

    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('delete', $project);

        $this->projectService->destroy($project);

        return response()->json([
            'message' => 'Projeto removido com sucesso.',
        ], 200);
    }
}