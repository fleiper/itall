<?php

namespace App\Models;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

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
    protected $casts = [
        'status' => Status::class,
        'prioridade' => Prioridade::class,
        'prazo' => 'date'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function subtarefas(){
        return $this->hasMany(Subtarefa::class, 'tarefa_id');
    }
    public function equipeApoio(){
        return $this->belongsToMany(User::class, 'tarefas_usuarios');
    }
    protected $attributes = [
        'status' => 'pendente'
    ];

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

    public function scopeVencimentoAntes(Builder $query, string $data): Builder
    {
        return $query->whereDate('prazo', '<=', $data);
    }
}
