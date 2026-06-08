<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            return User::create($data);
        });
    }

    public function getById(int $id): User
    {
        return User::findOrFail($id);
    }

    public function update(int $id, array $data): User
    {
        $user = $this->getById($id);
        $user->update($data);

        return $user;
    }

    public function delete(int $id): void
    {
        $user = $this->getById($id);
        $user->delete();
    }
}