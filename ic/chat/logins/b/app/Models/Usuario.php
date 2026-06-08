<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios';

    protected $fillable = [
        'nome',
        'email',
        'senha_hash'
    ];

    protected $hidden = [
        'senha_hash'
    ];

    public function getAuthPassword()
    {
        return $this->senha_hash;
    }
}