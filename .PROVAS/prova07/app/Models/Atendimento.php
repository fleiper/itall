<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Status;
use App\Models\User;

class Atendimento extends Model
{
    protected $fillable = [
        'titulo',
        'status',
        'descricao',
        'user_id'
    ];
    public function casts()
    {
        return [
            'status' => Status::class
        ];
    }
    protected $attributes = [
        'status' => 'pendente'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
