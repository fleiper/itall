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
            'prioridade' => Prioridade::class,
        ];
    }
    protected $attributes = [
        'status' => 'pendente'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function subtarefa()
    {
        return $this->hasMany(Subtarefa::class, 'tarefa_id');
    }
    public function equipeApoio()
    {
        return $this->belongsToMany(User::class, 'tarefa_usuario');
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
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }
    public function scopeData(Builder $query, string $data): Builder
    {
        return $query->whereDate('prazo', '<=', $data);
    }
    public function scopeOrdem($query, string $campo, string $ordem)
    {
        $permitidos = ['prazo', 'prioridade', 'titulo', 'status'];
        if(!in_array($campo, $permitidos)){
            $campo = 'prazo';
        }
        $ordem = strtolower($ordem) === 'desc' ? 'desc' : 'asc';
        if ($campo === 'prioridade') {
            $raw = $ordem === 'asc' ? "FIELD(prioridade, 'alta', 'media', 'baixa')" : "FIELD(prioridade, 'baixa', 'media', 'alta')";
            return $query->orderByRaw($raw);
        }
        return $query->orderBy($campo, $ordem);
    }
    public function scopeFiltragem($query, array $filtros)
    {

        return $query
            ->when($filtros['prioridade'] ?? null, fn($query, $valor) => $query->where('prioridade', $valor))
            ->when($filtros['status'] ?? null, fn($query, $valor) => $query->where('status', $valor))
            ->when($filtros['equipe'] ?? null, fn($query, $valor) => $query->whereHas('user', fn($user) => $user->where('equipe', $valor)))
            ->when(isset($filtros['data_inicio'], $filtros['data_fim']),fn($query) => $query->whereBetween('prazo', [
                $filtros['data_inicio'],
                $filtros['data_fim']
            ]));
    }
    public function scopeUsuario($query, int $UserId)
    {
        return $query->where('user_id', $UserId);
    }
}
