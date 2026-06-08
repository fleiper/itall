<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Livro;

class LivroService
{

    public function getAll(): Collection
    {
        return Livro::all();
    }
    public function getById(int $id): Livro
    {
        return Livro::findOrFail($id);
    }
    public function create(array $data): Livro
    {
        return Livro::create($data);
    }
    public function update(int $id, array $data): Livro
    {
        $livro = Livro::findOrFail($id);
        $livro->update($data);
        return $livro;
    }
    public function delete(int $id): void
    {
        $livro = Livro::findOrFail($id);
        $livro->delete();
    }

    public function getLivros(int $bibliotecario_id): Collection
    {
        return Livro::where('bibliotecario_id', $bibliotecario_id)->get();
    }   
}
