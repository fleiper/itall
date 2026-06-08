<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historico extends Model
{
    protected $table = 'historicos';
    
    // Desativa a coluna updated_at já que usamos apenas criado_em / created_at
    const UPDATED_AT = null;

    protected $fillable = [
        'expressao',
        'resultado'
    ];
}