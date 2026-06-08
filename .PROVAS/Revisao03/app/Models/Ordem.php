<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cola;
use App\Enums\Status;

class Ordem extends Model
{
    protected $table = 'ordens';
    protected $fillable=[
        'titulo','descricao','status','colaborador_id'
    ];
    public function casts(): array{
        return [
            'status'=> Status::class
        ];
    }
    public function colaborador(){
        return $this->belongsTo(Cola::class);
    }
}
