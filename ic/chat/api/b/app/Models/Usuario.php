<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Usuario extends Authenticatable implements JWTSubject
{
    protected $table = 'usuarios';
    protected $fillable = ['nome', 'email', 'senha'];
    protected $hidden = ['senha'];

    public function getAuthPassword() { return $this->senha; }

    public function projetos() {
        return $this->hasMany(Projeto::class, 'usuario_id');
    }

    public function getJWTIdentifier() { return $this->getKey(); }
    public function getJWTCustomClaims() { return []; }
}