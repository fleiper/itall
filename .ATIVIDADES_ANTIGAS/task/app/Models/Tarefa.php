<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Status;
use App\Models\User;
class Tarefa extends Model
{
    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'user_id'
    ];

    public function casts():array{
        return[
            'status'  => Status::class
        ];
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    
}
