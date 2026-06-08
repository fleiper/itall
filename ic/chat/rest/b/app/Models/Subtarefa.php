<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subtarefa extends Model
{
    protected $table = 'subtarefas';
    public $timestamps = false;

    protected $fillable = ['titulo', 'concluida', 'tarefa_id'];

    protected $casts = [
        'concluida' => 'boolean'
    ];

    public function tarefa()
    {
        return $this->belongsTo(Tarefa::class, 'tarefa_id');
    }
}