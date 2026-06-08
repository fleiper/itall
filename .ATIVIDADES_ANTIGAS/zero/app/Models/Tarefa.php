<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Status;
use App\Enums\Prioridade;

class Tarefa extends Model
{


    protected $casts = [
        'status' => Status::class,
        'prioridade' => Prioridade::class,
       
    ];
    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'prazo',
        'prioridade',
        'projeto_id',
        'responsavel_id'
    ];
    public function projeto()
    {
        return $this->belongsTo(Projeto::class);
    }
    public function subtarefas()
    {
        return $this->hasMany(Subtarefa::class);
    }
    public function responsavel()
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }
}
