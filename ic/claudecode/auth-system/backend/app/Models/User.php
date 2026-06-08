<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nome',
        'email',
        'senha_hash',
    ];

    protected $hidden = [
        'senha_hash',
        'remember_token',
    ];

    /**
     * Redireciona getAuthPassword() para nosso campo personalizado.
     * O Guard do Laravel usa esse método ao verificar a senha.
     */
    public function getAuthPassword(): string
    {
        return $this->senha_hash;
    }

    // ── Contrato JWTSubject ────────────────────────────────────

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'nome'  => $this->nome,
            'email' => $this->email,
        ];
    }
}
