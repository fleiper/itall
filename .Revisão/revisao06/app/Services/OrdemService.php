<?php

namespace App\Services;

use App\Models\Ordem;
use Illuminate\Database\Eloquent\Collection;

class OrdemService
{
    public function guard()
    {
        return auth()->guard('api');
    }

    public function getAll(): Collection
    {
        return Ordem::where('user_id', $this->guard()->id())->get();
    }
    public function find(int $id): Ordem
    {
        $ordem = Ordem::findOrFail($id);
        if ($ordem->user_id !== $this->guard()->id()) {
            abort(403);
        }
        return $ordem;
    }
    public function create(array $data): Ordem
    {

        $data['user_id'] = $this->guard()->id();
        $ordem = Ordem::create($data);

        return $ordem->fresh();
    }
    public function update(int $id, array $data): Ordem
    {
        $ordem = Ordem::findOrFail($id);
        if ($ordem->user_id !== $this->guard()->id()) {
            abort(403);
        }
        $ordem->update($data);
        return $ordem;
    }
    public function delete(int $id): void
    {
        $ordem = Ordem::findOrFail($id);
        if ($ordem->user_id !== $this->guard()->id()) {
            abort(403);
        }
        $ordem->delete();
    }
}
