<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Enums\Cargo;

class User extends Authenticatable implements JWTSubject
{
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'cargo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🔥 CAST CORRETO (UNIFICADO)
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'cargo' => Cargo::class,
        ];
    }

    // JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // RELACIONAMENTOS (já deixei pronto)
    public function tarefas()
    {
        return $this->hasMany(Tarefa::class, 'responsavel_id');
    }

    public function subtarefas()
    {
        return $this->hasMany(Subtarefa::class, 'responsavel_id');
    }

    public function projetosGerenciados()
    {
        return $this->hasMany(Projeto::class, 'manager_id');
    }
}