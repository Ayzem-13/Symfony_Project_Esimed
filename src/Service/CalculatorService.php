<?php

namespace App\Service;

use App\Entity\Milestone;
use App\Enum\TaskStatus;

class CalculatorService
{

    public function getMilestoneProgress(Milestone $milestone): float
    {
        $tasks = $milestone->getTasks();

        if ($tasks->isEmpty()) {
            return 0.0;
        }

        $totalProgress = 0;
        foreach ($tasks as $task) {
            $status = $task->getStatusEnum();
            $totalProgress += match ($status) {
                TaskStatus::PENDING => 0,
                TaskStatus::IN_PROGRESS => 50,
                TaskStatus::COMPLETED => 100,
                default => 0,
            };
        }

        return $totalProgress / $tasks->count();
    }
}
