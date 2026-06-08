<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historico extends Model
{
    protected $table = 'historicos';

    protected $fillable = [
        'expressao',
        'resultado'
    ];
}