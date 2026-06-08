<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ordem;
class Cola extends Model
{
    protected $table = 'colaboradores';
    protected $fillable=[
        'nome', 'email'
    ];
    public function ordem(){
        return $this->hasMany(Ordem::class);
    }
}
