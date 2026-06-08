<?php

namespace App\Services;

use App\Models\Compra;
use Illuminate\Support\Collection;

class CompraService
{
    public function getAll(): Collection
    {
        return Compra::all();
    }

    public function getById(int $id): Compra
    {
        return Compra::findOrFail($id);
    }

    public function create(array $data): Compra
    {
        return Compra::create($data);
    }

    public function update(int $id, array $data): Compra
    {
        $compra = Compra::findOrFail($id);
        $compra->update($data);

        return $compra;
    }

    public function delete(int $id): void
    {
        $compra = Compra::findOrFail($id);
        $compra->delete();
    }
}