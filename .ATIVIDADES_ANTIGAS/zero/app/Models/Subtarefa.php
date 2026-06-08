<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Status;
use App\Enums\Prioridade;
class Subtarefa extends Model
{
    protected $casts = [
    'status' => Status::class,
    'prioridade' => Prioridade::class,
];
    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'prazo',
        'prioridade',
        'tarefa_id',
        'responsavel_id'
    ];
    public function responsavel()
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }
    public function tarefa()
    {
        return $this->belongsTo(Tarefa::class);
    }
}
