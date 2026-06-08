<?php
namespace App\Services;
use Illuminate\Support\Collection;
use App\Models\Agenda;

class AgendaService
{
    public function getAll(): Collection
    {
        return Agenda::all();
    }
    public function getById(int $id): Agenda
    {
        return Agenda::findOrFail($id);
    }
    public function create(array $data): Agenda
    {
        return Agenda::create($data);
    }
    public function update(int $id, array $data): Agenda
    {
        $agenda = Agenda::findOrFail($id);
        $agenda->update($data);
        return $agenda;
    }
    public function delete(int $id): void
    {
        $agenda = Agenda::findOrFail($id);
        $agenda->delete();
    }
}
