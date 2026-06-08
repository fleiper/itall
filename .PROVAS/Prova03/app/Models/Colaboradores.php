<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ordens;

class Colaboradores extends Model
{
    protected $fillable = [
        'nome',
        'email'
    ];
    public function cola()
    {
        return $this->hasMany(Ordens::class);
    }
}
