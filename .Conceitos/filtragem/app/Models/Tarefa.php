<?php

namespace App\Models;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
    protected $fillable = [
        'titulo',
        'descricao',
        'prazo',
        'prioridade',
        'status',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function subtarefas()
    {
        return $this->hasMany(Subtarefa::class, 'tarefa_id');
    }
  
    public function casts(): array
    {
        return [
            'prioridade' => Prioridade::class,
            'status' => Status::class,
        ];
    }
    protected $attributes = [
        'status' => 'pendente'
    ];

    public function scopeEquipe(Builder $query, string $equipe): Builder{
        return $query->whereHas('user', function ($q) use ($equipe){ //irei esquecer esse trecho
            $q->where('equipe', $equipe);
        });
    }
    public function scopePrioridade(Builder $query, string $prioridade):Builder{
        return $query->where('prioridade', $prioridade);
    }
    public function scopeStatus(Builder $query, string $status):Builder{
        return $query->where('status', $status);
    }
    public function scopeDataVencimento(Builder $query, string $data):Builder{
        return $query->whereDate('prazo', '<', $data);
    }
    public function scopeOrdenacao($query, string $sort, string $ordem){
        if($sort === 'prioridade'){
            $raw = $ordem === 'asc' ? "FIELD(prioridade, 'alta', 'media', 'baixa')" : "FIELD(prioridade, 'baixa', 'media', 'alta')";
            return $query->orderByRaw($raw);
        }
        return $query->orderBy($sort, $ordem);
    }
    public function scopeFiltros($query, array $filtros){
        return $query
        ->when($filtros['prioridade'] ?? null, fn($q, $valor)=> $q->where('prioridade',$valor))
        ->when($filtros['status'] ?? null, fn($q, $valor) => $q->where('status', $valor))
        ->when($filtros['data_incio'] ?? null && ($filtros['data_fim'] ?? null), fn($q)=>
        $q->whereBetween('prazo', [
        $filtros['data_incio'],
        $filtros['data_fim']]))
        ->when($filtros['equipe'] ?? null, fn($q, $valor)=> $q->whereHas('user', fn($u) => $u->where('equipe', $valor)));
    }
    public function scopeUsuario($query, int $userId){
        return $query->where('user_id', $userId);
    }
    
}
