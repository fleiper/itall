<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Enums\Status;
class Ordem extends Model
{
    protected $fillable=[
        'titulo', 'status', 'descricao', 'user_id'
    ];
    public function casts(){
        return [
            'status' => Status::class
        ];
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
