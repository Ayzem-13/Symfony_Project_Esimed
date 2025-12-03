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

        $totalProgress = 0;
        foreach ($milestones as $milestone) {
            $milestoneProgress = $this->milestoneCalculator->getProgress($milestone);

            if ($milestoneProgress === 100.0) {
                $totalProgress += 100;
            } else {
                $totalProgress += $milestoneProgress;
            }
        }

        return $totalProgress / $milestones->count();
    }
}
