<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enum\Status;
use App\Models\User;

class Tarefa extends Model
{
    protected $fillable = ['titulo', 'descricao', 'status', 'user_id'];

    protected function casts() :array{
        return [
            'status' => Status::class
        ];
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
