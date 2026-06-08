<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Biblio;

class BiblioService
{

    public function getAll(): Collection
    {
        return Biblio::all();
    }
    public function getById(int $id): Biblio
    {
        return Biblio::findOrFail($id);
    }
    public function create(array $data): Biblio
    {
        return Biblio::create($data);
    }
    public function update(int $id, array $data): Biblio
    {
        $biblio = Biblio::findOrFail($id);
        $biblio->update($data);
        return $biblio;
    }
    public function delete(int $id): void
    {
        $biblio = Biblio::findOrFail($id);
        $biblio->delete();
    }
   
}
