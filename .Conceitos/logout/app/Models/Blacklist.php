<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'token_hash',
        'revogado_em'
    ];
}
