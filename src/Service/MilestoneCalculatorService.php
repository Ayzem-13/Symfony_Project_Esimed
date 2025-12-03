<?php

namespace App\Service;

use App\Entity\Milestone;
use App\Entity\Task;
use App\Enum\TaskStatus;

class MilestoneCalculatorService
{
    public function getProgress(Milestone $milestone): float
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

    public function getTheoreticalEndDate(Milestone $milestone): ?\DateTimeImmutable
    {
        $tasks = $milestone->getTasks();

        if ($tasks->isEmpty()) {
            return null;
        }

        $latestEndDate = null;

        foreach ($tasks as $task) {
            $taskEndDate = $this->calculateTaskEndDate($task);

            if ($taskEndDate === null) {
                continue;
            }

            if ($latestEndDate === null || $taskEndDate > $latestEndDate) {
                $latestEndDate = $taskEndDate;
            }
        }

        return $latestEndDate;
    }

    private function calculateTaskEndDate(Task $task): ?\DateTimeImmutable
    {
        $startDate = $this->getTaskStartDate($task);

        if ($startDate === null) {
            return null;
        }

        $workloadDays = $task->getWorkloadDays();
        if ($workloadDays === null || $workloadDays <= 0) {
            return $startDate;
        }

        return $startDate->modify("+{$workloadDays} days");
    }

    private function getTaskStartDate(Task $task): ?\DateTimeImmutable
    {
        $previousTask = $task->getPreviousTask();

        if ($previousTask !== null) {
            $previousEndDate = $this->calculateTaskEndDate($previousTask);
            if ($previousEndDate !== null) {
                return $previousEndDate;
            }
        }

        if ($task->getActualStartDate() !== null) {
            return $task->getActualStartDate();
        }

        return $task->getPlannedStartDate();
    }
}
