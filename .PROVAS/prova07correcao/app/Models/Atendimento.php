<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;

class Atendimento extends Model
{
    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'user_id'
    ];
    public function casts()
    {
        return [
            'status' => Status::class
        ];
    }
    public function atendimentos()
    {
        return $this->belongsTo(User::class);
    }
    protected $attributes = [
        'status' => 'pendente'
    ];
}
