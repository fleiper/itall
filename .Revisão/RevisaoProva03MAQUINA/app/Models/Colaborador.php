<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Colaborador extends Model implements JWTSubject
{
      protected $table = 'colaboradores'; // 🔥 FIX FORÇADO
    protected $fillable=[
        'nome', 'email'
    ];

    public function ordens(){
        return $this->hasMany(Ordem::class);
    }
    public function getJWTIdentifier(){
        return $this->getKey();
    }
    public function getJWTCustomClaims(){
        return[];
    }
}
