<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Livro;
class Biblio extends Model
{
    protected $fillable = [
        'nome', 'email'
    ];

    public function livro(){
        return $this->hasMany(Livro::class, 'bibliotecario_id');
    }
}
