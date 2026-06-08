<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrega extends Model
{
    protected $fillable = [
        'status',
        'viagem_id',
        'user_id'
    ];

    public function viagem()
    {
        return $this->belongsTo(Viagem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}