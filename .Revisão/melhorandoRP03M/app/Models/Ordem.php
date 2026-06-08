<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cola;
use App\Enums\Status;

class Ordem extends Model
{
    protected $table = 'ordens';
    protected $fillable =['titulo', 'descricao', 'status', 'colaborador_id'];

    public function colaborador(){
        return $this->belongTo(Cola::class, 'colaborador_id');
    }
    public function casts(){
        return [
            'status'=> Status::class
        ];
    }
}
