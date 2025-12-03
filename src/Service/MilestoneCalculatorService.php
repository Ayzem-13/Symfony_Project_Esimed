<?php

namespace App\Service;

use App\Entity\Milestone;
use App\Entity\Task;
use App\Enum\TaskStatus;

/**
 * Service to calculate milestone progress and theoretical end date.
 */
class MilestoneCalculatorService
{
    /**
     * Calculate the progress of a milestone as a percentage.
     * - PENDING task = 0%
     * - IN_PROGRESS task = 50%
     * - COMPLETED task = 100%
     */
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

    /**
     * Calculate the theoretical end date of a milestone.
     * Based on the task that finishes last, considering workload and start date.
     */
    public function getTheoreticalEndDate(Milestone $milestone): ?\DateTimeImmutable
    {
        $tasks = $milestone->getTasks();

        if ($tasks->isEmpty()) {
            return null;
        }

        $latestEndDate = null;

        foreach ($tasks as $task) {
            $taskEndDate = $this->calculateTaskEndDate($task, []);

            if ($taskEndDate === null) {
                continue;
            }

            if ($latestEndDate === null || $taskEndDate > $latestEndDate) {
                $latestEndDate = $taskEndDate;
            }
        }

        return $latestEndDate;
    }

    /**
     * Calculate the end date of a task (start date + workload days).
     */
    private function calculateTaskEndDate(Task $task, array $visited): ?\DateTimeImmutable
    {
        $taskObjectId = spl_object_id($task);

        
        if (isset($visited[$taskObjectId])) {
            return null;
        }
        $visited[$taskObjectId] = true;

        $startDate = $this->getTaskStartDate($task, $visited);

        if ($startDate === null) {
            return null;
        }

        $workloadDays = $task->getWorkloadDays();
        if ($workloadDays === null || $workloadDays <= 0) {
            return $startDate;
        }

        return $startDate->modify("+{$workloadDays} days");
    }

    /**
     * Get the start date of a task.
     * Priority: previous task end date > actual start date > planned start date.
     */
    private function getTaskStartDate(Task $task, array $visited): ?\DateTimeImmutable
    {
        // If task has a previous task, start after it ends
        $previousTask = $task->getPreviousTask();
        if ($previousTask !== null) {
            $previousEndDate = $this->calculateTaskEndDate($previousTask, $visited);
            if ($previousEndDate !== null) {
                return $previousEndDate;
            }
        }

        // Use actual start date if task has started
        if ($task->getActualStartDate() !== null) {
            return $task->getActualStartDate();
        }

        // Otherwise use planned start date
        return $task->getPlannedStartDate();
    }
}
