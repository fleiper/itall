<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Enums\Priority;
use App\Enums\Status;

use App\Models\Project;
use App\Models\Subtask;
use App\Models\User;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'deadline',
        'status',
        'priority',
        'responsible_id',
        'created_by',
    ];

    protected $casts = [
        'deadline' => 'date',
        'status' => Status::class,
        'priority' => Priority::class,
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    public function subtasks()
    {
        return $this->hasMany(Subtask::class);
    }
}