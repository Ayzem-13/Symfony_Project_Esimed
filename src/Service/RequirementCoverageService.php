<?php

namespace App\Service;

use App\Entity\Project;
use App\Enum\TaskStatus;

/**
 * Service to calculate requirement coverage rate for a project.
 */
class RequirementCoverageService
{
    /**
     * Calculate the coverage rate of requirements as a percentage.
     * A requirement is fully covered when all its linked tasks are completed.
     */
    public function getCoverageRate(Project $project): float
    {
        $requirements = $project->getRequirements();

        if ($requirements->isEmpty()) {
            return 0.0;
        }

        $completedCount = 0;

        foreach ($requirements as $requirement) {
            $tasks = $requirement->getTasks();

            // Skip requirements with no tasks
            if ($tasks->isEmpty()) {
                continue;
            }

            // Check if all tasks are completed
            $allCompleted = true;
            foreach ($tasks as $task) {
                if ($task->getStatusEnum() !== TaskStatus::COMPLETED) {
                    $allCompleted = false;
                    break;
                }
            }

            if ($allCompleted) {
                $completedCount++;
            }
        }

        return ($completedCount / $requirements->count()) * 100;
    }
}
