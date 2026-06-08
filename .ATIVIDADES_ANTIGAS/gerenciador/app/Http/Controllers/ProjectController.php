<?php

namespace App\Http\Controllers;

use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectService $projectService
    ) {}

    public function index(): JsonResponse
    {
        $projects = $this->projectService->getUserProjects(Auth::guard('api')->user());

        return response()->json([
            'message' => 'Lista de projetos do usuário autenticado',
            'data' => ProjectResource::collection($projects),
        ], 200);
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $this->authorize('create', Project::class);

        $project = $this->projectService->createProject(
            $request->validated(),
            Auth::guard('api')->user()
        );

        return response()->json([
            'message' => 'Projeto criado com sucesso',
            'data' => new ProjectResource($project),
        ], 201);
    }

    public function show(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        $project->load(['creator', 'members', 'tasks'])->loadCount(['members', 'tasks']);

        return response()->json([
            'message' => 'Projeto encontrado',
            'data' => new ProjectResource($project),
        ], 200);
    }

    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $updatedProject = $this->projectService->updateProject(
            $project,
            $request->validated()
        );

        return response()->json([
            'message' => 'Projeto atualizado com sucesso',
            'data' => new ProjectResource($updatedProject),
        ], 200);
    }

    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('delete', $project);

        $this->projectService->deleteProject($project);

        return response()->json([
            'message' => 'Projeto deletado com sucesso',
        ], 200);
    }
}