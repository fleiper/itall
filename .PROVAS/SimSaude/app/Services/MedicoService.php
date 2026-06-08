<?php
namespace App\Services;

use Illuminate\Support\Collection;
use App\Models\Medico;

class MedicoService
{
    public function getAll() :Collection{
        return Medico::all();
    }
     public function getById(int $id) :Medico{
        return Medico::findOrFail($id);
    }
     public function create(array $data) :Medico{
        return Medico::create($data);
    }
     public function update(int $id, array $data) :Medico{
        $medico = Medico::findOrFail($id);
        $medico->update($data);
        return $medico;
    }
     public function delete(int $id) :void{
        $medico = Medico::findOrFail($id);
        $medico->delete();
    }
    public function getAgendas(int $profissionais_id) :Collection{
        $medico = Medico::with('agendamentos')->find($profissionais_id);
        if(!$medico){
        throw new \Exception('Profissional não encontrado');

        } 
        return $medico->agendamentos;
    }
   public function getAgendasByStatus(int $profissionais_id,string $status) :Collection{
        $medico = Medico::with(['agendamentos' => function($query) use ($status){
            $query->where('status', $status);
        }])->find($profissionais_id);
        if(!$medico){
            throw new \Exception('Profissional não encontrado');
        }
        return $medico->agendamentos;
   }
}