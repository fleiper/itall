<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subtarefa extends Model
{
    protected $fillable = [
        'descricao', 'user_id', 'tarefa_id', 'status'
    ];
    public function tarefa(){
        return $this->belongsTo(Tarefa::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
