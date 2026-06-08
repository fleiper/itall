<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subtarefa extends Model
{
    protected $fillable = [
        'titulo',
        'concluida',
        'tarefa_id'
    ];

    public function tarefa()
    {
        return $this->belongsTo(Tarefa::class);
    }
}