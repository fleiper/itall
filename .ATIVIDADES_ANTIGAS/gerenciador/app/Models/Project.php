<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Team;
class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'team',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'team' => Team::class,
        ];
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'project_user');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}