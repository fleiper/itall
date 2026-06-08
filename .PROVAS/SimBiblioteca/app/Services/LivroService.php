<?php

namespace App\Services;

use App\Models\Livro;
use Illuminate\Database\Eloquent\Collection;

class LivroService
{


    public function getAll(): Collection
    {
        return Livro::all();
    }

    public function findById(int $id): Livro
    {
        return Livro::findOrFail($id);
    }
    public function create(array $data): Livro
    {
        return Livro::create($data);
    }

    public function update(int $id, array $data): Livro
    {
        $Biblioteca = Livro::findOrFail($id);
        $Biblioteca->update($data);
        return $Biblioteca;
    }

    public function delete(int $id): void
    {
        $Biblioteca = Livro::findOrFail($id);
        $Biblioteca->delete();
    }
    public function tudo(int $bibliotecario_id){
        return Livro::where('bibliotecario_id', $bibliotecario_id)->get();
    }
}
