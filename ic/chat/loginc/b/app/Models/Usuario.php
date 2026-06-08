<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Usuario extends Authenticatable implements JWTSubject
{
    protected $table = 'usuarios';

    protected $fillable = [
        'nome',
        'email',
        'senha_hash'
    ];

    protected $hidden = [
        'senha_hash'
    ];

    const CREATED_AT = 'criado_em';
    const UPDATED_AT = null;

    public function getAuthPassword()
    {
        return $this->senha_hash;
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}