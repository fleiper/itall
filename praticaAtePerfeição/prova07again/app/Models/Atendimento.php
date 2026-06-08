<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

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
    public function users()
    {
        return $this->belongsTo(User::class);
    }
    protected $attributes = [
        'status' => 'pendente'
    ];
}
