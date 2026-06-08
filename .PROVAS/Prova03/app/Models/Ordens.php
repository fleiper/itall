<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Colaboradores;
use App\Enums\Status;

class Ordens extends Model
{

    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'colabores_id'
    ];
    public function dono()
    {
        return $this->belongsTo(Colaboradores::class);
    }
    public function casts(): array
    {
        return [
            'status' => Status::class
        ];
    }
}
