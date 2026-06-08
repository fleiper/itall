<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Agenda;

class Medico extends Model
{
    protected $table = 'profissionais';
    protected $fillable = ['nome', 'email'];

    public function agendamentos()
    {
        return $this->hasMany(Agenda::class, 'profissionais_id');
    }
}
