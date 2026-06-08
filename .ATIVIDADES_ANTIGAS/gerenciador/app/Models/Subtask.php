<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Status;
use App\Enums\Priority;

class Subtask extends Model
{
    protected $fillable = [
        'task_id',
        'title',
        'description',
        'deadline',
        'status',
        'priority',
        'responsible_id',
        'created_by',
    ];

    public function casts(): array
    {
        return [
            'status' => Status::class,
            'priority' => Priority::class,
        ];
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}