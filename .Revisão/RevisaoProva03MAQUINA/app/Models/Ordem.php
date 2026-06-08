<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Status;

class Ordem extends Model
{
          protected $table = 'ordens'; // 🔥 FIX FORÇADO

    protected $fillable =[
        'titulo', 'descricao', 'status', 'colaborador_id'
    ];
    public function colaborador()
    {
        return $this->belongsTo(Colaborador::class);
    }
    protected function casts(): array{
        return[
            'status' => Status::class
        ];
    }
}
