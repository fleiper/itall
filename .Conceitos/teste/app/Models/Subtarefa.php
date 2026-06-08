<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subtarefa extends Model
{
    protected $fillable =[
        'descricao', 'status', 'user_id', 'tarefa_id'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function tarefa(){
        return $this->belongsTo(Tarefa::class);
    }
}
