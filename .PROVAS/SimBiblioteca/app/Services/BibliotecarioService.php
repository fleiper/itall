<?php

namespace App\Services;

use App\Models\Biblioteca;
use Illuminate\Database\Eloquent\Collection;

class BibliotecarioService
{


    public function getAll(): Collection
    {
        return Biblioteca::all();
    }

    public function findById(int $id): Biblioteca
    {
        return Biblioteca::findOrFail($id);
    }
    public function create(array $data): Biblioteca
    {
        return Biblioteca::create($data);
    }

    public function update(int $id, array $data): Biblioteca
    {
        $Biblioteca = Biblioteca::findOrFail($id);
        $Biblioteca->update($data);
        return $Biblioteca;
    }

    public function delete(int $id): void
    {
        $Biblioteca = Biblioteca::findOrFail($id);
        $Biblioteca->delete();
    }
    
}
