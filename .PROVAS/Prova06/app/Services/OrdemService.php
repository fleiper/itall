<?php

namespace App\Services;

use Exception;
use Tymon\JWTAuth\JWTGuard;
use App\Models\Ordem;
use Illuminate\Database\Eloquent\Collection;

class OrdemService
{
    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function all(): Collection
    {
        return Ordem::where('user_id', $this->guard()->id())->get();
    }
    public function find(int $id): Ordem
    {
        $ordem = Ordem::findOrFail($id);
        if ($ordem->user_id !== $this->guard()->id()) {
            abort(403, 'erro');
        }
        return $ordem;
    }
    public function create(array $data): Ordem
    {
        $data['user_id'] = $this->guard()->id();

        return Ordem::create($data);
    }
    public function update(int $id, array $data): Ordem
    {
        $Ordem = Ordem::findOrFail($id);
        if ($Ordem->user_id !== $this->guard()->id()) {
            abort(403);
        }
        $Ordem->update($data);
        return $Ordem;
    }
    public function delete(int $id): void
    {
        $Ordem = Ordem::findOrFail($id);
        if ($Ordem->user_id !== $this->guard()->id()) {
            abort(403);
        }
        $Ordem->delete();
    }
}
