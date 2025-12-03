<?php

namespace App\Service;

use App\Entity\Project;

class ProjectCalculatorService
{
    public function __construct(
        private MilestoneCalculatorService $milestoneCalculator
    ) {
    }

    public function getTheoreticalEndDate(Project $project): ?\DateTimeImmutable
    {
        $milestones = $project->getMilestones();

        if ($milestones->isEmpty()) {
            return null;
        }

        $lastMilestone = null;
        foreach ($milestones as $milestone) {
            if ($lastMilestone === null || $milestone->getPlannedDeliveryDate() > $lastMilestone->getPlannedDeliveryDate()) {
                $lastMilestone = $milestone;
            }
        }

        $endDate = $this->milestoneCalculator->getTheoreticalEndDate($lastMilestone);
        if ($endDate === null) {
            return null;
        }

        $offsetDays = 0;
        foreach ($milestones as $milestone) {
            if ($milestone->getActualDeliveryDate() !== null) {
                $diff = $milestone->getPlannedDeliveryDate()->diff($milestone->getActualDeliveryDate());
                $offsetDays += (int) $diff->format('%r%a');
            }
        }

        return $offsetDays !== 0 ? $endDate->modify("{$offsetDays} days") : $endDate;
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
