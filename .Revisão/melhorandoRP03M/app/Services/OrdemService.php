<?php

namespace App\Services;

use App\Models\Ordem;
use Illuminate\Database\Eloquent\Collection;

class OrdemService
{
    public function getAll(): Collection
    {
        return Ordem::all();
    }
    public function getById(int $id): Ordem
    {
        return Ordem::findOrFail($id);
    }
    public function create(array $data): Ordem
    {
        return Ordem::create($data);
    }
    public function update(int $id, array $data): Ordem
    {
        $ordem = Ordem::findOrFail($id);
        $ordem->update($data);
        return $ordem;
    }
    public function delete(int $id): void
    {
        $ordem = Ordem::findOrFail($id);
        $ordem->delete();
    }
    public function getByColaboradorId(int $colaboradorId): Collection
    {
        return Ordem::where('colaborador_id', $colaboradorId)->get();
    }
}
