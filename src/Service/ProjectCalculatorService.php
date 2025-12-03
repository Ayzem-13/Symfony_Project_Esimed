<?php

namespace App\Service;

use App\Entity\Project;

/**
 * Service to calculate project progress and theoretical end date.
 */
class ProjectCalculatorService
{
    public function __construct(
        private MilestoneCalculatorService $milestoneCalculator
    ) {
    }

    /**
     * Calculate the theoretical end date of a project.
     * Based on the last milestone's theoretical end date + time offset from completed milestones.
     */
    public function getTheoreticalEndDate(Project $project): ?\DateTimeImmutable
    {
        $milestones = $project->getMilestones();

        if ($milestones->isEmpty()) {
            return null;
        }

        // Find the last milestone by planned delivery date
        $lastMilestone = null;
        foreach ($milestones as $milestone) {
            if ($lastMilestone === null || $milestone->getPlannedDeliveryDate() > $lastMilestone->getPlannedDeliveryDate()) {
                $lastMilestone = $milestone;
            }
        }

        // Get theoretical end date of the last milestone
        $endDate = $this->milestoneCalculator->getTheoreticalEndDate($lastMilestone);
        if ($endDate === null) {
            return null;
        }

        // Calculate total offset from completed milestones (actual - planned)
        $offsetDays = 0;
        foreach ($milestones as $milestone) {
            if ($milestone->getActualDeliveryDate() !== null) {
                $diff = $milestone->getPlannedDeliveryDate()->diff($milestone->getActualDeliveryDate());
                $offsetDays += (int) $diff->format('%r%a');
            }
        }

        return $offsetDays !== 0 ? $endDate->modify("{$offsetDays} days") : $endDate;
    }

    /**
     * Calculate the progress of a project as a percentage.
     * Based on completed milestones count + current milestone progress.
     */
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

            // Count completed milestones and find the first in-progress milestone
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
