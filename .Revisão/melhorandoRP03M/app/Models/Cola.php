<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ordem;
use Tymon\JWTAuth\Contracts\JWTSubject;
class Cola extends Model implements JWTSubject
{
    protected $table = 'colaboradores';
    protected $fillable=['nome', 'email'];

    public function ordens(){
        return $this->hasMany(Ordem::class, 'colaborador_id');
    }
    public function getJWTIdentifier(){
        return $this->getKey();
    }
    public function getJWTCustomClaims(){
        return [];
    }
}
