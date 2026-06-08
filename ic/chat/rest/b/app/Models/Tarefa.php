<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
    protected $table = 'tarefas';
    public $timestamps = false;

    protected $fillable = ['titulo', 'status', 'projeto_id'];

    public function projeto()
    {
        return $this->belongsTo(Projeto::class, 'projeto_id');
    }

    public function subtarefas()
    {
        return $this->hasMany(Subtarefa::class, 'tarefa_id');
    }
}