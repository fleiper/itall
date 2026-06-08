<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Biblioteca;
use App\Enums\Status;
class Livro extends Model
{
        protected $table = 'livros';

    protected $fillable=[
        'titulo', 'descricao', 'status', 'bibliotecario_id'
    ];

    public function bibliotecario(){
        return $this->belongsTo(Biblioteca::class, 'bibliotecario_id');
    }
    public function casts(){
        return [
            'status' => Status::class
        ];
    }
}
