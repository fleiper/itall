<?php

namespace App\Services;

use App\Models\Subtask;
class SubtaskService
{
    public function createSubtask(array $data): Subtask
    {
        return Subtask::create($data);
    }

    public function updateSubtask(Subtask $subtask, array $data): Subtask
    {
        $subtask->update($data);
        return $subtask;
    }

    public function deleteSubtask(Subtask $subtask): void
    {
        $subtask->delete();
    }
}