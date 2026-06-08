<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use \App\Enums\Status;
class Manutencao extends Model
{
    protected $fillable =[
        'equipamento',
        'descricao',
        'status'
    ];
    public function casts():array{
        return [
            'status' => Status::class,
        ];
    }
}
