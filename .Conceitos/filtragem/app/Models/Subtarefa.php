<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tarefa;
class Subtarefa extends Model
{
    protected $fillable =[
        'descricao', 'status', 'tarefa_id', 'user_id'
    ];
    public function tarefa(){
        return $this->belongsTo(Tarefa::class, 'tarefa_id');
    }
      public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
