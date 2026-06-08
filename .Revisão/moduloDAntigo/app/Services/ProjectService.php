<?php
namespace App\Services;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Project;
class ProjectService
{
    public function getAll() :Collection{
            return Project::all();
    }
     public function getById(int $id) :Project{
            return Project::findOrFail($id);
    }
     public function create(array $data) :Project{
            return Project::create($data);
    }
     public function update(int $id, array $data) :Project{
        $project = Project::findOrFail($id);
        $project->update($data);
        return $project;
    }
     public function delete(int $id) :void{
        $project = Project::findOrFail($id);
        $project->delete();
    }
}