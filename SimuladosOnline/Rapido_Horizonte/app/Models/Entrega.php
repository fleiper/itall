<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrega extends Model
{
    protected $fillable = ['status', 'viagem_id', 'cidade', 'user_id'];

    public function viagem(){
        return $this->belongsTo(Viagem::class, 'viagem_id');
    }
}
