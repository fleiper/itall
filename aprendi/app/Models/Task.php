<?php

namespace App\Models;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'titulo',
        'status',
        'prioridade',
        'prazo',
        'descricao',
        'user_id'
    ];
    protected $attributes = [
        'status' => 'pendente'
    ];
    public function casts(): array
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
    public function subtarefa()
    {
        return $this->hasMany(Subtask::class, 'tarefa_id');
    }
    public function tarefaApoio()
    {
        return $this->belongsToMany(User::class, 'tarefas_usuarios');
    }
    //esqueci todos os return
    public function scopeEquipe(Builder $query, string $equipe): Builder
    {
        return $query->whereHas('user_id', function ($q) use ($equipe) {
            $q->where('user', $equipe);
        });
    }
    public function scopePrioridade(Builder $query, string $prioridade): Builder
    {
        return $query->where('prioridade', $prioridade);
    }
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }
    public function scopeDataValida(Builder $query, string $date): Builder
    {
        return  $query->whereDate("prazo", '<=', $date);
    }

    public function scopeFiltragem($query, array $filtros)
    {
        return $query
            ->when($filtros['prioridade'] ?? null, fn($query, $valor) => $query->where('prioridade', $valor))
            ->when($filtros['status'] ?? null, fn($query, $valor) => $query->where('status', $valor))
            ->when($filtros['data_inicio'] ?? null && ($filtros['data_fim'] ?? null), fn($query) => $query->whereBetween('prazo', [
                $filtros['data_inicio'],
                $filtros['data_fim']
            ]))
            ->when($filtros['equipe'] ?? null, fn($query, $valor) => $query->whereHas('user', fn($q) => $q->where('equipe', $valor)));
    }
    public function scopeOrdenacao($query, string $campo, string $ordem)
    {
        if ($campo === "prioridade") {
            $raw = $ordem === 'asc' ? "FIELD(prioridade, 'alta', 'media', 'baixa')" : "FIELD(prioridade, 'baixa', 'media', 'alta')";
            return $query->orderByRaw($raw);
        }
        return $query->orderBy($campo, $ordem);
    }
    public function scpeUsuario($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
