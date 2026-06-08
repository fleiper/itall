<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Livro;
class Biblioteca extends Model
{
    protected $table = 'bibliotecario';
    protected $fillable = [
        'nome',
        'email'
    ];
    public function livros()
    {
        return [$this->hasMany(Livro::class, 'bibliotecario_id')];
    }
}
