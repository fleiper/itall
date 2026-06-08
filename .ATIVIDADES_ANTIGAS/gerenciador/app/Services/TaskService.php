<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Auth\Access\AuthorizationException;

class TaskService
{
    public function getUserTasks(User $user): Collection
    {
        return Task::with(['project', 'responsible', 'creator', 'subtasks'])
            ->where(function ($query) use ($user) {
                $query->where('responsible_id', $user->id)
                      ->orWhere('created_by', $user->id)
                      ->orWhereHas('project.members', function ($q) use ($user) {
                          $q->where('users.id', $user->id);
                      });
            })
            ->get();
    }

    public function createTask(array $data, User $user): Task
    {
        $project = Project::with('members')->findOrFail($data['project_id']);

        $this->ensureUserBelongsToProject($project, $user->id);
        $this->ensureResponsibleBelongsToProject($project, $data['responsible_id']);

        $task = Task::create([
            'project_id' => $project->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'deadline' => $data['deadline'] ?? null,
            'status' => $data['status'] ?? 'pending',
            'priority' => $data['priority'] ?? 'medium',
            'responsible_id' => $data['responsible_id'],
            'created_by' => $user->id,
        ]);

        return $task->load(['project', 'responsible', 'creator']);
    }

    public function updateTask(Task $task, array $data, User $user): Task
    {
        $project = $task->project()->with('members')->first();

        $this->ensureUserBelongsToProject($project, $user->id);

        if (isset($data['responsible_id'])) {
            $this->ensureResponsibleBelongsToProject($project, $data['responsible_id']);
        }

        $task->update([
            'title' => $data['title'] ?? $task->title,
            'description' => $data['description'] ?? $task->description,
            'deadline' => $data['deadline'] ?? $task->deadline,
            'status' => $data['status'] ?? $task->status,
            'priority' => $data['priority'] ?? $task->priority,
            'responsible_id' => $data['responsible_id'] ?? $task->responsible_id,
        ]);

        return $task->fresh()->load(['project', 'responsible', 'creator']);
    }

    public function deleteTask(Task $task): void
    {
        $task->delete();
    }

    private function ensureUserBelongsToProject(Project $project, int $userId): void
    {
        $belongs = $project->created_by === $userId
            || $project->members()->where('users.id', $userId)->exists();

        if (! $belongs) {
            throw new AuthorizationException('Você não pertence a este projeto.');
        }
    }

    private function ensureResponsibleBelongsToProject(Project $project, int $responsibleId): void
    {
        $belongs = $project->created_by === $responsibleId
            || $project->members()->where('users.id', $responsibleId)->exists();

        if (! $belongs) {
            throw new AuthorizationException('O responsável precisa ser membro do projeto.');
        }
    }
}