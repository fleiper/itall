<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    
    protected $fillable=[
        'produto',
        'preco',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }   
}
