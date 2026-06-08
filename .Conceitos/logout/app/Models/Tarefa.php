<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
    protected $fillable = [
        'titulo',
        'prazo',
        'prioridade',
        'status',
        'descricao',
        'user_id'
    ];
    public function casts()
    {
        return [
            'status' => Status::class
        ];
    }
    protected $attributes = [
        'status' => 'pendente'
    ];
    public function users(){
        return $this->belongsTo(User::class);
    }
}
