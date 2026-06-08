<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Status;

class OrdemDeManutencao extends Model
{
    //enviar informações para as colunas da tabela de maneira segura
    protected $fillable = [
        'equipamento',
        'descricao',
        'status'
    ];
    public function casts(): array
    {
        return [
            //utilizar classe enum
            'status' => Status::class
        ];
    }
}
