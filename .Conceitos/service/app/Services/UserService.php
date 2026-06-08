<?php

namespace App\Services;

use App\Models\Tarefa;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class UserService
{
    public function listar(): Collection
    {
        return User::all();
    }
    public function find(int $id): User
    {
        return User::findOrFail(($id));
    }
    public function create(array $data): User
    {
        return User::create($data);
    }
    public function update(int $id, array $data): User
    {
        $user = User::findOrFail($id);
        $user->update($data);
        return $user;
    }
    public function delete(int $id): void
    {
        $user = User::findOrFail($id);
        $user->delete();
    }
}
