<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Biblio;
class Livro extends Model
{
    protected $fillable=[
        'titulo', 'descricao', 'status', 'bibliotecario_id'
    ];

    public function bibio(){
        return $this->belongsTo(Biblio::class, 'bibliotecario_id');
    }
}
