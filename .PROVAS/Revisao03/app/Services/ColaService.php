<?php

namespace App\Services;

use Illuminate\Support\Collection;
use App\Models\Cola;

class ColaService
{

    public function getAll(): Collection
    {
        return Cola::all();
    }
    public function getById(int $id): Cola
    {
        return Cola::findOrFail($id);
    }
    public function create(array $data): Cola
    {
        return Cola::create($data);
    }
    public function update(int $id, array $data): Cola
    {
        $cola = Cola::findOrFail($id);
        $cola->update($data);
        return $cola;
    }
    public function delete(int $id): void
    {
        $cola = Cola::findOrFail($id);
        $cola->delete();
    }
}
