<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model
{
    public $timestamps = false; //esqueci essa linha

    protected $fillable = [
        'token_hash',
        'expirado_em'
    ];
}
