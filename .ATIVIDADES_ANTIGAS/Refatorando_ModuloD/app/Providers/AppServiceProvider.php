<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\Project;
use App\Models\Task;
use App\Models\Subtask;

use App\Policies\ProjectPolicy;
use App\Policies\TaskPolicy;
use App\Policies\SubtaskPolicy;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Project::class, ProjectPolicy::class);
        Gate::policy(Task::class, TaskPolicy::class);
        Gate::policy(Subtask::class, SubtaskPolicy::class);
    }
}