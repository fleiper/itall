<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
    protected $fillable = ['titulo','status','projeto_id'];

    public function subtarefas()
    {
        return $this->hasMany(Subtarefa::class);
    }
}
