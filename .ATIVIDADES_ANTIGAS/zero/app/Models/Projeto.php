<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projeto extends Model
{
    protected $fillable = [
        'nome',
        'descricao',
        'manager_id'

    ];
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
    public function tarefas()
    {
        return $this->hasMany(Tarefa::class);
    }
}
