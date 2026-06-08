<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Status;
use App\Enums\Priority;
use App\Enums\Team;

class Task extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'deadline',
        'status',
        'priority',
        'responsible_id',
        'created_by'
    ];
    public function casts(): array
    {
        return [
            'status' => Status::class,
            'priority' => Priority::class,
        ];
    }
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subtasks()
    {
        return $this->hasMany(Subtask::class);
    }
}
