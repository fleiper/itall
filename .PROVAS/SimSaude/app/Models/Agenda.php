<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enum\Status;
use App\Models\Medico;

class Agenda extends Model
{
    protected $table = 'agendamentos';
    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'profissionais_id'
    ];

    public function casts(): array
    {
        return [
            'status' => Status::class
        ];
    }
    public function profissional()
    {
        return $this->belongsTo(Medico::class, 'profissionais_id');
    }
}
