<?php

namespace App\Models;

use App\Enums\Frota;
use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;

class Viagem extends Model
{
    protected $fillable = [
        'titulo', 'destino', 'frota', 'prazo', 'status', 'prioridade','user_id'
    ];
    public function casts(){
        return[
            'status' => Status::class,
            'prioridade' => Prioridade::class,
            'frota' => Frota::class
        ];
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function entregas(){
        return $this->hasMany(Entrega::class, 'viagem_id');
    }
}
