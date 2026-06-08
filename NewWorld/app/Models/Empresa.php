<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $fillable = [
        'nome',
        'endereco',
        'telefone',
        'email',
        'nome_dono',
        'telefone_dono',
        'email_dono',
        'nome_contato',
        'telefone_contato',
        'email_contato',
        'ativo'
    ];
    public function produtos(){
        return $this->hasMany(Produto::class);
    }
}
