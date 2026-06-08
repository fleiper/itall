<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Enums\Status;

class Ordem extends Model
{
    protected $fillable = [
        'titulo', 'descricao', 'status', 'user_id'
    ];
    public function users(){
        return $this->belongsTo(User::class);
    }
    public function casts(){
        return[
            'status' => Status::class
        ];
    }
}
