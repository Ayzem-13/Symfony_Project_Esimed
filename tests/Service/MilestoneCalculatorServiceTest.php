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

    private function createTaskWithStatus(TaskStatus $status): Task
    {
        $task = $this->createMock(Task::class);
        $task->method('getStatusEnum')->willReturn($status);
        return $task;
    }
}
