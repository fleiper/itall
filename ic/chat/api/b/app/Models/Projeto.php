<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Projeto extends Model
{
    protected $fillable = ['nome', 'descricao', 'usuario_id'];

    public function usuario() { return $this->belongsTo(Usuario::class); }
    public function tarefas() { return $this->hasMany(Tarefa::class); }
}

