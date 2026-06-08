<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $fillable = [
        'nome',
        'email',
        'senha_hash',
    ];

    protected $hidden = [
        'senha_hash',
    ];

    // Mapeamento necessário para o Laravel saber onde buscar a senha hash
    public function getAuthPassword()
    {
        return $this->senha_hash;
    }

    // Métodos JWTSubject
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}