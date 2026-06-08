<?php

namespace App\Services;

use App\Models\Tarefa;
use Illuminate\Support\Collection;
use Tymon\JWTAuth\JWTGuard;

class TarefaService
{

    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function checkDono(Tarefa $Tarefa)
    {
        if ($Tarefa->user_id !== $this->guard()->id()) {
            abort(403);
        }
    }
    public function all(array $filtros = []): Collection
    {
        return Tarefa::query()->usuario($this->guard()->id())->filtros($filtros)->ordenacao($filtros['sort'], $filtros['ordem'])->get();
    }
    public function find(int $id): Tarefa
    {
        $Tarefa = Tarefa::with('subtarefas')->findOrFail($id);
        $this->checkDono($Tarefa);
        return $Tarefa;
    }
    public function create(array $data): Tarefa
    {
        $data['user_id'] = $this->guard()->id();
        return Tarefa::create($data);
    }
    public function update(int $id, array $data): Tarefa
    {
        $Tarefa = Tarefa::findOrFail($id);
        if ($Tarefa->subtarefas()->where('status', '!=', 'concluida')->exists()) {
            abort(422, 'existem subtarefas pendentes');
        }
        $this->checkDono($Tarefa);
        $Tarefa->update($data);
        return $Tarefa;
    }
    public function delete(int $id): void
    {
        $Tarefa = Tarefa::with('subtarefas')->findOrFail($id);
        $this->checkDono($Tarefa);
        if ($Tarefa->subtarefas()->where('status', 'pendente')->count() > 0) {
            abort(409);
        }
        $Tarefa->delete();
    }
}
// versão original
//  $SortsPermitidos= ['prazo', 'prioridade', 'titulo', 'status'];
//         $sort = $filtros['sort'] ?? 'prazo';
//         $ordem = strtolower($filtros['ordem'] ?? 'asc');

//         if (!in_array($sort, $SortsPermitidos)){
//             $sort = 'prazo';
//         }
//         $ordem = $ordem === 'desc' ? 'desc':'asc';

//         $query = Tarefa::query()->where('user_id', $this->guard()->id()) //PrioridadeDado = alta,media,baixa
//         ->when($filtros['prioridade'] ?? null, fn($queryModel, $PrioridadeDado) => $queryModel->prioridade($PrioridadeDado))
//         ->when($filtros['status'] ?? null, fn($queryModel, $StatusDados) =>$queryModel->status($StatusDados))
//         ->when($filtros['DataVencimento'] ?? null, fn($queryModel, $DataValor)=>$queryModel->dataVencimento($DataValor))
//         ->when($filtros['equipe'] ?? null, fn($queryModel, $aqueleDiferentao) =>$queryModel->equipe($aqueleDiferentao));


//         if($sort === 'prioridade'){
//             $query->orderByRaw(
//                 $ordem === 'asc'? "FIELD(prioridade, 'alta', 'media', 'baixa')" : "FIELD(prioridade, 'baixa', 'media','alta')"
//             );
//         }else{
//             $query->orderBy($sort, $ordem);
//         }
//         return $query->get(); //esqueci essa linha
//     }



// atualização gepete para form request
// public function all(array $filtros = []): Collection
// {
//     $query = Tarefa::query()
//         ->where('user_id', $this->guard()->id())

//         ->when($filtros['prioridade'] ?? null,
//             fn($q, $v) => $q->prioridade($v)
//         )

//         ->when($filtros['status'] ?? null,
//             fn($q, $v) => $q->status($v)
//         )

//         ->when(
//             ($filtros['data_inicio'] ?? null) && ($filtros['data_fim'] ?? null),
//             fn($q) => $q->whereBetween('prazo', [
//                 $filtros['data_inicio'],
//                 $filtros['data_fim']
//             ])
//         )

//         ->when($filtros['equipe'] ?? null,
//             fn($q, $v) => $q->equipe($v)
//         );

//     // ordenação
//     if ($filtros['sort'] === 'prioridade') {
//         $ordem = $filtros['ordem'] === 'asc'
//             ? "FIELD(prioridade, 'alta', 'media', 'baixa')"
//             : "FIELD(prioridade, 'baixa', 'media', 'alta')";

//         $query->orderByRaw($ordem);
//     } else {
//         $query->orderBy($filtros['sort'], $filtros['ordem']);
//     }

//     return $query->get();
// }