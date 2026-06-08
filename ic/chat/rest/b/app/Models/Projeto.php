<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projeto extends Model
{
    protected $table = 'projetos';
    public $timestamps = false;

    protected $fillable = ['nome', 'descricao', 'usuario_id'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function tarefas()
    {
        return $this->hasMany(Tarefa::class, 'projeto_id');
    }
}