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

    public function testGetProgressWithCompletedAndCurrentMilestone(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $milestone1 = $this->createMock(Milestone::class);
        $milestone1->method('getTasks')->willReturn(new ArrayCollection([$task1]));

        $task2 = $this->createTaskWithStatus(TaskStatus::PENDING);
        $task3 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $milestone2 = $this->createMock(Milestone::class);
        $milestone2->method('getTasks')->willReturn(new ArrayCollection([$task2, $task3]));

        $task4 = $this->createTaskWithStatus(TaskStatus::PENDING);
        $milestone3 = $this->createMock(Milestone::class);
        $milestone3->method('getTasks')->willReturn(new ArrayCollection([$task4]));

        $project = $this->createMock(Project::class);
        $project->method('getMilestones')->willReturn(new ArrayCollection([$milestone1, $milestone2, $milestone3]));

        $result = $this->service->getProgress($project);

        $this->assertEquals(50.0, $result);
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

    public function testGetProgressWithMultipleCompletedAndOneCurrent(): void
    {
        // Milestone 1: 100% completed
        $task1 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $milestone1 = $this->createMock(Milestone::class);
        $milestone1->method('getTasks')->willReturn(new ArrayCollection([$task1]));

        $task2 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $milestone2 = $this->createMock(Milestone::class);
        $milestone2->method('getTasks')->willReturn(new ArrayCollection([$task2]));

        $task3 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $task4 = $this->createTaskWithStatus(TaskStatus::IN_PROGRESS);
        $task5 = $this->createTaskWithStatus(TaskStatus::PENDING);
        $milestone3 = $this->createMock(Milestone::class);
        $milestone3->method('getTasks')->willReturn(new ArrayCollection([$task3, $task4, $task5]));

        $project = $this->createMock(Project::class);
        $project->method('getMilestones')->willReturn(new ArrayCollection([$milestone1, $milestone2, $milestone3]));

        $result = $this->service->getProgress($project);

        $this->assertEquals(250.0 / 3, $result);
    }

    public function testGetProgressWithOnlyNotStartedMilestones(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::PENDING);
        $milestone1 = $this->createMock(Milestone::class);
        $milestone1->method('getTasks')->willReturn(new ArrayCollection([$task1]));

        $task2 = $this->createTaskWithStatus(TaskStatus::PENDING);
        $milestone2 = $this->createMock(Milestone::class);
        $milestone2->method('getTasks')->willReturn(new ArrayCollection([$task2]));

        $project = $this->createMock(Project::class);
        $project->method('getMilestones')->willReturn(new ArrayCollection([$milestone1, $milestone2]));

        $result = $this->service->getProgress($project);

        $this->assertEquals(0.0, $result);
    }

    private function createTaskWithStatus(TaskStatus $status): Task
    {
        $task = $this->createMock(Task::class);
        $task->method('getStatusEnum')->willReturn($status);
        return $task;
    }
}
