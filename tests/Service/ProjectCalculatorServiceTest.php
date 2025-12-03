<?php

namespace App\Tests\Service;

use App\Entity\Milestone;
use App\Entity\Project;
use App\Entity\Task;
use App\Enum\TaskStatus;
use App\Service\MilestoneCalculatorService;
use App\Service\ProjectCalculatorService;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

class ProjectCalculatorServiceTest extends TestCase
{
    private ProjectCalculatorService $service;

    protected function setUp(): void
    {
        $milestoneCalculator = new MilestoneCalculatorService();
        $this->service = new ProjectCalculatorService($milestoneCalculator);
    }

    public function testGetProgressWithNoMilestones(): void
    {
        $project = $this->createMock(Project::class);
        $project->method('getMilestones')->willReturn(new ArrayCollection());

        $result = $this->service->getProgress($project);

        $this->assertEquals(0.0, $result);
    }

    public function testGetProgressWithAllCompletedMilestones(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $task2 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $milestone1 = $this->createMock(Milestone::class);
        $milestone1->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2]));

        $task3 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $milestone2 = $this->createMock(Milestone::class);
        $milestone2->method('getTasks')->willReturn(new ArrayCollection([$task3]));

        $project = $this->createMock(Project::class);
        $project->method('getMilestones')->willReturn(new ArrayCollection([$milestone1, $milestone2]));

        $result = $this->service->getProgress($project);

        $this->assertEquals(100.0, $result);
    }

    public function testGetProgressWithOneMilestoneInProgress(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::PENDING);
        $task2 = $this->createTaskWithStatus(TaskStatus::IN_PROGRESS);
        $task3 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2, $task3]));

        $project = $this->createMock(Project::class);
        $project->method('getMilestones')->willReturn(new ArrayCollection([$milestone]));

        $result = $this->service->getProgress($project);

        $this->assertEquals(50.0, $result);
    }

    public function testGetTheoreticalEndDate(): void
    {
        $task1 = $this->createMock(Task::class);
        $task1->method('getPlannedStartDate')->willReturn(new \DateTimeImmutable('2025-01-01'));
        $task1->method('getActualStartDate')->willReturn(null);
        $task1->method('getWorkloadDays')->willReturn(5);
        $task1->method('getPreviousTask')->willReturn(null);

        $milestone1 = $this->createMock(Milestone::class);
        $milestone1->method('getTasks')->willReturn(new ArrayCollection([$task1]));
        $milestone1->method('getPlannedDeliveryDate')->willReturn(new \DateTimeImmutable('2025-01-10'));
        $milestone1->method('getActualDeliveryDate')->willReturn(new \DateTimeImmutable('2025-01-15'));

        $task2 = $this->createMock(Task::class);
        $task2->method('getPlannedStartDate')->willReturn(new \DateTimeImmutable('2025-01-20'));
        $task2->method('getActualStartDate')->willReturn(null);
        $task2->method('getWorkloadDays')->willReturn(10);
        $task2->method('getPreviousTask')->willReturn(null);

        $milestone2 = $this->createMock(Milestone::class);
        $milestone2->method('getTasks')->willReturn(new ArrayCollection([$task2]));
        $milestone2->method('getPlannedDeliveryDate')->willReturn(new \DateTimeImmutable('2025-02-01'));
        $milestone2->method('getActualDeliveryDate')->willReturn(null);

        $project = $this->createMock(Project::class);
        $project->method('getMilestones')->willReturn(new ArrayCollection([$milestone1, $milestone2]));

        $this->assertEquals(new \DateTimeImmutable('2025-02-04'), $this->service->getTheoreticalEndDate($project));
    }

    private function createTaskWithStatus(TaskStatus $status): Task
    {
        $task = $this->createMock(Task::class);
        $task->method('getStatusEnum')->willReturn($status);
        return $task;
    }
}
