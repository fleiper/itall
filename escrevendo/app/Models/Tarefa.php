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
        'status',
        'prioridade',
        'user_id',
        'prazo'
    ];

    public function casts()
    {
        return [
            'status' => Status::class,
            'prioridade' => Prioridade::class
        ];
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function subtarefas() //o nome dessa model (ver task service)
    {
        return $this->hasMany(Subtarefa::class);
    }
    public function apoioEquipe()
    {
        return $this->belongsToMany(User::class, 'tarefas_usuarios');
    }

    public function scopeEquipe(Builder $query, string $equipe): Builder
    {
        return $query->whereHas('user', function ($q) use ($equipe) {
            $q->where('equipe', $equipe);
        });
    }
    public function scopePrioridade(Builder $query, string $prioridade): Builder
    {
        return $query->where('prioridade', $prioridade);
    }

    public function scopeDataValida(Builder $query, string $prazo): Builder
    {
        return $query->whereDate('prazo', '<=', $prazo);
    }
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeFiltros($query, array $filtros)
    { //declarar query
        return $query
            ->when($filtros['prioridade'] ?? null, fn($query, $valor) => $query->where('prioridade', $valor))
            ->when($filtros['status'] ?? null, fn($query, $valor) => $query->where('status', $valor))
            ->when($filtros['data_inicio'] ??  null && ($filtros['data_fim'] ?? null), fn($query) => $query->whereBetween('prazo', [
                $filtros['data_inicio'],
                $filtros['data_fim']
            ]))
            ->when($filtros['equipe'] ?? null, fn($query, $valor) => $query->whereHas('user', fn($u) => $u->where('equipe', $valor)));
    }
    public function scopeOrdenacao($query, string $campo, string $ordem){
            if($campo === 'prioridade'){
                $raw = $ordem === 'asc' ? "FIELD(prioridade, 'alta', 'media', 'baixa')" : "FIELD(prioridade, 'baixa', 'media', 'alta')";
                return $query->orderByRaw($raw);
            }
            return $query->orderBy($campo, $ordem);

    }
    public function scopeUsuario($query, int $userId){
            return $query->where('user_id', $userId);
    }
}
