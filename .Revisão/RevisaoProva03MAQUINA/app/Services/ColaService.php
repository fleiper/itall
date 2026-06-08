<?php
namespace App\Services;
use App\Models\Colaborador;
use Illuminate\Database\Eloquent\Collection;

class ColaService
{
    public function listAll(): Collection
    {
        return Colaborador::all();
    }
    public function listById(int $id): Colaborador
    {
        return Colaborador::findOrFail($id);
    }
    public function create(array $data): Colaborador
    {
        return Colaborador::create($data);
    }
    public function update(int $id, array $data): Colaborador
    {
        $cola = Colaborador::findOrFail($id);
        $cola->update($data);
        return $cola;
    }
    public function delete(int $id): void
    {
        $cola = Colaborador::findOrFail($id);
        $cola->delete();
    }
}
