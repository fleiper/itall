<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProjectService
{
    public function listForUser(int $authUserId): Collection
    {
        return Project::with(['creator', 'members', 'tasks'])
            ->where('created_by', $authUserId)
            ->orWhereHas('members', function ($query) use ($authUserId) {
                $query->where('users.id', $authUserId);
            })
            ->get();
    }

    public function show(Project $project): Project
    {
        return $project->load(['creator', 'members', 'tasks']);
    }

    public function store(array $data, int $authUserId): Project
    {
        return DB::transaction(function () use ($data, $authUserId) {
            $memberIds = $data['members'] ?? [];
            unset($data['members']);

            $data['created_by'] = $authUserId;

            $project = Project::create($data);

            $allMembers = array_unique(array_merge($memberIds, [$authUserId]));

            if (!empty($allMembers)) {
                $this->validateProjectMembers($allMembers, $project->team->value);
                $project->members()->sync($allMembers);
            }

            return $project->load(['creator', 'members', 'tasks']);
        });
    }

    public function update(Project $project, array $data): Project
    {
        return DB::transaction(function () use ($project, $data) {
            $memberIds = $data['members'] ?? null;
            unset($data['members']);

            $futureTeam = $data['team'] ?? $project->team->value;

            $project->update($data);

            if (!is_null($memberIds)) {
                $allMembers = array_unique(array_merge($memberIds, [$project->created_by]));

                $this->validateProjectMembers($allMembers, $futureTeam);
                $project->members()->sync($allMembers);
            }

            return $project->load(['creator', 'members', 'tasks']);
        });
    }

    public function destroy(Project $project): void
    {
        $project->delete();
    }

    private function validateProjectMembers(array $memberIds, string $projectTeam): void
    {
        $users = User::whereIn('id', $memberIds)->get();

        foreach ($users as $user) {
            if ($user->role->value === 'manager') {
                continue;
            }

            if (!$user->team || $user->team->value !== $projectTeam) {
                throw ValidationException::withMessages([
                    'members' => ["O usuário {$user->name} não é compatível com a equipe do projeto."],
                ]);
            }
        }
    }
}