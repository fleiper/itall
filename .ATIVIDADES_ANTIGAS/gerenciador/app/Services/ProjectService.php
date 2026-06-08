<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class ProjectService
{
    public function getUserProjects(User $user): Collection
    {
        return Project::with(['creator', 'members'])
            ->withCount(['members', 'tasks'])
            ->where(function ($query) use ($user) {
                $query->where('created_by', $user->id)
                      ->orWhereHas('members', function ($q) use ($user) {
                          $q->where('users.id', $user->id);
                      });
            })
            ->get();
    }

    public function createProject(array $data, User $user): Project
    {
        $project = Project::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'team' => $data['team'] ?? $user->team,
            'created_by' => $user->id,
        ]);

        $project->members()->attach($user->id);

        return $project->load(['creator', 'members'])->loadCount(['members', 'tasks']);
    }

    public function updateProject(Project $project, array $data): Project
    {
        $project->update([
            'name' => $data['name'] ?? $project->name,
            'description' => $data['description'] ?? $project->description,
            'team' => $data['team'] ?? $project->team,
        ]);

        return $project->fresh()->load(['creator', 'members'])->loadCount(['members', 'tasks']);
    }

    public function deleteProject(Project $project): void
    {
        $project->delete();
    }
}