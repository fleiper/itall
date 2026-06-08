<?php

namespace App\Services;

use App\Enums\Status;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TaskService
{
    public function listForUser(int $authUserId): Collection
    {
        return Task::with(['project', 'creator', 'responsible', 'subtasks'])
            ->where('created_by', $authUserId)
            ->orWhere('responsible_id', $authUserId)
            ->orWhereHas('project.members', function ($query) use ($authUserId) {
                $query->where('users.id', $authUserId);
            })
            ->get();
    }

    public function show(Task $task): Task
    {
        return $task->load(['project', 'creator', 'responsible', 'subtasks']);
    }

    public function store(array $data, int $authUserId): Task
    {
        return DB::transaction(function () use ($data, $authUserId) {
            $project = Project::findOrFail($data['project_id']);

            $this->validateResponsibleForProject(
                (int) $data['responsible_id'],
                $project
            );

            $data['created_by'] = $authUserId;

            $task = Task::create($data);

            return $task->load(['project', 'creator', 'responsible', 'subtasks']);
        });
    }

    public function update(Task $task, array $data): Task
    {
        return DB::transaction(function () use ($task, $data) {
            if (
                isset($data['status']) &&
                $data['status'] === Status::COMPLETED->value
            ) {
                $this->validateTaskCanBeCompleted($task);
            }

            if (isset($data['responsible_id'])) {
                $this->validateResponsibleForProject(
                    (int) $data['responsible_id'],
                    $task->project
                );
            }

            $task->update($data);

            return $task->load(['project', 'creator', 'responsible', 'subtasks']);
        });
    }

    public function destroy(Task $task): void
    {
        $task->delete();
    }

    private function validateResponsibleForProject(int $responsibleId, Project $project): void
    {
        $user = User::findOrFail($responsibleId);

        if ($user->role->value === 'manager') {
            return;
        }

        if (!$user->team || $user->team->value !== $project->team->value) {
            throw ValidationException::withMessages([
                'responsible_id' => ['O responsável da tarefa não é compatível com a equipe do projeto.'],
            ]);
        }

        $isProjectCreator = $project->created_by === $user->id;

        $isProjectMember = $project->members()
            ->where('users.id', $user->id)
            ->exists();

        if (!$isProjectCreator && !$isProjectMember) {
            throw ValidationException::withMessages([
                'responsible_id' => ['O responsável da tarefa precisa estar vinculado ao projeto.'],
            ]);
        }
    }

    private function validateTaskCanBeCompleted(Task $task): void
    {
        $hasPendingSubtasks = $task->subtasks()
            ->whereIn('status', [
                Status::PENDING->value,
                Status::IN_PROGRESS->value,
            ])
            ->exists();

        if ($hasPendingSubtasks) {
            throw ValidationException::withMessages([
                'status' => ['A tarefa não pode ser concluída enquanto houver subtarefas pendentes ou em andamento.'],
            ]);
        }
    }
}