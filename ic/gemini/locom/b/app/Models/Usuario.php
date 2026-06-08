<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Usuario extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $table = 'usuarios';

    public $timestamps = false; // Gerenciado manualmente ou via banco (criado_em)

    protected $fillable = [
        'nome',
        'email',
        'senha_hash',
    ];

    protected $hidden = [
        'senha_hash',
    ];

    // Mapeamento para o JWT-Auth encontrar a senha correta
    public function getAuthPassword()
    {
        return $this->senha_hash;
    }

    // Métodos obrigatórios da Interface JWTSubject
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}