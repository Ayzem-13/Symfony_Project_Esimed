<?php

namespace App\Service;

use App\Entity\Project;

class ProjectCalculatorService
{
    public function __construct(
        private MilestoneCalculatorService $milestoneCalculator
    ) {
    }

    public function getProgress(Project $project): float
    {
        $milestones = $project->getMilestones();

        if ($milestones->isEmpty()) {
            return 0.0;
        }

        $completedMilestonesCount = 0;
        $currentMilestoneProgress = 0.0;
        $hasCurrentMilestone = false;

        foreach ($milestones as $milestone) {
            $milestoneProgress = $this->milestoneCalculator->getProgress($milestone);

            if ($milestoneProgress === 100.0) {
                $completedMilestonesCount++;
            } elseif (!$hasCurrentMilestone && $milestoneProgress > 0.0) {
                $currentMilestoneProgress = $milestoneProgress;
                $hasCurrentMilestone = true;
            }
        }

        $totalProgress = ($completedMilestonesCount * 100) + $currentMilestoneProgress;

        return $totalProgress / $milestones->count();
    }
}
