<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';

    protected $fillable = ['nome','email','senha_hash'];

    protected $hidden = ['senha_hash'];

    public function setSenhaHashAttribute($value)
    {
        $this->attributes['senha_hash'] = bcrypt($value);
    }
}