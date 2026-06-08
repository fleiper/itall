<?php

namespace App\Models;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;

class Viagem extends Model
{
    protected $fillable = [
        'titulo',
        'destino',
        'prazo',
        'prioridade',
        'user_id',
        'status',
        'frota'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function entregas()
    {
        return $this->hasMany(Entrega::class);
    }
    public function casts()
    {
        return [
            'status' => Status::class,
            'prioridade' => Prioridade::class
        ];
    }
}
