<?php

namespace App\Tests\Service;

use App\Entity\Milestone;
use App\Entity\Task;
use App\Enum\TaskStatus;
use App\Service\MilestoneCalculatorService;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

class MilestoneCalculatorServiceTest extends TestCase
{
    private MilestoneCalculatorService $service;

    protected function setUp(): void
    {
        $this->service = new MilestoneCalculatorService();
    }

    public function testGetProgressWithNoTasks(): void
    {
        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection());

        $result = $this->service->getProgress($milestone);

        $this->assertEquals(0.0, $result);
    }

    public function testGetProgressWithAllPendingTasks(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::PENDING);
        $task2 = $this->createTaskWithStatus(TaskStatus::PENDING);

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2]));

        $result = $this->service->getProgress($milestone);

        $this->assertEquals(0.0, $result);
    }

    public function testGetProgressWithAllInProgressTasks(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::IN_PROGRESS);
        $task2 = $this->createTaskWithStatus(TaskStatus::IN_PROGRESS);

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2]));

        $result = $this->service->getProgress($milestone);

        $this->assertEquals(50.0, $result);
    }

    public function testGetProgressWithAllCompletedTasks(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $task2 = $this->createTaskWithStatus(TaskStatus::COMPLETED);

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2]));

        $result = $this->service->getProgress($milestone);

        $this->assertEquals(100.0, $result);
    }

    public function testGetProgressWithMixedTasks(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::PENDING);      // 0%
        $task2 = $this->createTaskWithStatus(TaskStatus::IN_PROGRESS);  // 50%
        $task3 = $this->createTaskWithStatus(TaskStatus::COMPLETED);    // 100%
        $task4 = $this->createTaskWithStatus(TaskStatus::IN_PROGRESS);  // 50%

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2, $task3, $task4]));

        $result = $this->service->getProgress($milestone);

        // (0 + 50 + 100 + 50) / 4 = 50%
        $this->assertEquals(50.0, $result);
    }

    public function testGetTheoreticalEndDateWithNoTasks(): void
    {
        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection());

        $result = $this->service->getTheoreticalEndDate($milestone);

        $this->assertNull($result);
    }

    public function testGetTheoreticalEndDateWithSingleTask(): void
    {
        $plannedStartDate = new \DateTimeImmutable('2025-01-01');
        $workloadDays = 5;

        $task = $this->createMock(Task::class);
        $task->method('getPlannedStartDate')->willReturn($plannedStartDate);
        $task->method('getActualStartDate')->willReturn(null);
        $task->method('getWorkloadDays')->willReturn($workloadDays);
        $task->method('getPreviousTask')->willReturn(null);

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task]));

        $result = $this->service->getTheoreticalEndDate($milestone);

        $expectedDate = new \DateTimeImmutable('2025-01-06');
        $this->assertEquals($expectedDate, $result);
    }

    public function testGetTheoreticalEndDateWithActualStartDate(): void
    {
        $plannedStartDate = new \DateTimeImmutable('2025-01-01');
        $actualStartDate = new \DateTimeImmutable('2025-01-05');
        $workloadDays = 3;

        $task = $this->createMock(Task::class);
        $task->method('getPlannedStartDate')->willReturn($plannedStartDate);
        $task->method('getActualStartDate')->willReturn($actualStartDate);
        $task->method('getWorkloadDays')->willReturn($workloadDays);
        $task->method('getPreviousTask')->willReturn(null);

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task]));

        $result = $this->service->getTheoreticalEndDate($milestone);

        $expectedDate = new \DateTimeImmutable('2025-01-08');
        $this->assertEquals($expectedDate, $result);
    }

    public function testGetTheoreticalEndDateWithMultipleTasks(): void
    {
        $task1 = $this->createMock(Task::class);
        $task1->method('getPlannedStartDate')->willReturn(new \DateTimeImmutable('2025-01-01'));
        $task1->method('getActualStartDate')->willReturn(null);
        $task1->method('getWorkloadDays')->willReturn(5);
        $task1->method('getPreviousTask')->willReturn(null);

        $task2 = $this->createMock(Task::class);
        $task2->method('getPlannedStartDate')->willReturn(new \DateTimeImmutable('2025-01-10'));
        $task2->method('getActualStartDate')->willReturn(null);
        $task2->method('getWorkloadDays')->willReturn(10);
        $task2->method('getPreviousTask')->willReturn(null);

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2]));

        $result = $this->service->getTheoreticalEndDate($milestone);

        $expectedDate = new \DateTimeImmutable('2025-01-20');
        $this->assertEquals($expectedDate, $result);
    }

    public function testGetTheoreticalEndDateWithDependentTasks(): void
    {
        $task1 = $this->createMock(Task::class);
        $task1->method('getPlannedStartDate')->willReturn(new \DateTimeImmutable('2025-01-01'));
        $task1->method('getActualStartDate')->willReturn(null);
        $task1->method('getWorkloadDays')->willReturn(5);
        $task1->method('getPreviousTask')->willReturn(null);

        $task2 = $this->createMock(Task::class);
        $task2->method('getPlannedStartDate')->willReturn(new \DateTimeImmutable('2025-01-10'));
        $task2->method('getActualStartDate')->willReturn(null);
        $task2->method('getWorkloadDays')->willReturn(3);
        $task2->method('getPreviousTask')->willReturn($task1);

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2]));

        $result = $this->service->getTheoreticalEndDate($milestone);

        $expectedDate = new \DateTimeImmutable('2025-01-09');
        $this->assertEquals($expectedDate, $result);
    }

    private function createTaskWithStatus(TaskStatus $status): Task
    {
        $task = $this->createMock(Task::class);
        $task->method('getStatusEnum')->willReturn($status);
        return $task;
    }
}
