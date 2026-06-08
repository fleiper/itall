<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * Model Eloquent para a entidade Usuario.
 *
 * Implementa JWTSubject para integração com tymon/jwt-auth.
 * Estende Authenticatable para compatibilidade com o guard Laravel.
 *
 * @property int    $id
 * @property string $nome
 * @property string $email
 * @property string $senha_hash
 * @property \Carbon\Carbon $created_at  (criado_em)
 * @property \Carbon\Carbon $updated_at
 */
class Usuario extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    /**
     * Nome da tabela no banco de dados.
     */
    protected $table = 'usuarios';

    /**
     * Campos que podem ser preenchidos via mass assignment.
     */
    protected $fillable = [
        'nome',
        'email',
        'senha_hash',
    ];

    /**
     * Campos que NUNCA são expostos na serialização JSON.
     * Garante que senha_hash nunca vaze em respostas de API.
     */
    protected $hidden = [
        'senha_hash',
    ];

    /**
     * Mapeamento de tipos para casting automático.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Campo usado internamente pelo Laravel como "password".
     * Necessário para o guard de autenticação funcionar corretamente
     * com o campo personalizado 'senha_hash'.
     */
    public function getAuthPassword(): string
    {
        return $this->senha_hash;
    }

    // ─── JWTSubject ────────────────────────────────────────────

    /**
     * Retorna o identificador único do subject do JWT (sub claim).
     * Usamos o id do usuário.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Claims customizados adicionados ao payload do JWT.
     * Mantemos vazio para não expor dados sensíveis no token.
     */
    public function getJWTCustomClaims(): array
    {
        return [];
    }
}