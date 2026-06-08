<?php

namespace App\Services;

use App\Models\Subtask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubtaskService
{
    public function listForUser(int $authUserId): Collection
    {
        return Subtask::with(['task', 'creator', 'responsible'])
            ->where('created_by', $authUserId)
            ->orWhere('responsible_id', $authUserId)
            ->orWhereHas('task.project.members', function ($query) use ($authUserId) {
                $query->where('users.id', $authUserId);
            })
            ->get();
    }

    public function show(Subtask $subtask): Subtask
    {
        return $subtask->load(['task', 'creator', 'responsible']);
    }

    public function store(array $data, int $authUserId): Subtask
    {
        return DB::transaction(function () use ($data, $authUserId) {
            $task = Task::findOrFail($data['task_id']);

            $this->validateResponsibleForTaskProject(
                (int) $data['responsible_id'],
                $task
            );

            $data['created_by'] = $authUserId;

            $subtask = Subtask::create($data);

            return $subtask->load(['task', 'creator', 'responsible']);
        });
    }

    public function update(Subtask $subtask, array $data): Subtask
    {
        return DB::transaction(function () use ($subtask, $data) {
            if (isset($data['responsible_id'])) {
                $this->validateResponsibleForTaskProject(
                    (int) $data['responsible_id'],
                    $subtask->task
                );
            }

            $subtask->update($data);

            return $subtask->load(['task', 'creator', 'responsible']);
        });
    }

    public function destroy(Subtask $subtask): void
    {
        $subtask->delete();
    }

    private function validateResponsibleForTaskProject(int $responsibleId, Task $task): void
    {
        $user = User::findOrFail($responsibleId);
        $project = $task->project;

        if ($user->role->value === 'manager') {
            return;
        }

        if (!$user->team || $user->team->value !== $project->team->value) {
            throw ValidationException::withMessages([
                'responsible_id' => ['O responsável da subtarefa não é compatível com a equipe do projeto.'],
            ]);
        }

        $isProjectCreator = $project->created_by === $user->id;

        $isProjectMember = $project->members()
            ->where('users.id', $user->id)
            ->exists();

        if (!$isProjectCreator && !$isProjectMember) {
            throw ValidationException::withMessages([
                'responsible_id' => ['O responsável da subtarefa precisa estar vinculado ao projeto.'],
            ]);
        }
    }
}