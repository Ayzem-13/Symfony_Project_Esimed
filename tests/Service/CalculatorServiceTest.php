<?php

namespace App\Tests\Service;

use App\Entity\Milestone;
use App\Entity\Task;
use App\Enum\TaskStatus;
use App\Service\CalculatorService;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

class CalculatorServiceTest extends TestCase
{
    private CalculatorService $calculator;

    protected function setUp(): void
    {
        $this->calculator = new CalculatorService();
    }

    public function testGetMilestoneProgressWithMixedTasks(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::PENDING);
        $task2 = $this->createTaskWithStatus(TaskStatus::IN_PROGRESS);
        $task3 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $task4 = $this->createTaskWithStatus(TaskStatus::IN_PROGRESS);

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2, $task3, $task4]));

        $result = $this->calculator->getMilestoneProgress($milestone);

        $this->assertEquals(50.0, $result);
    }

    public function testGetMilestoneProgressWithNoTasks(): void
    {
        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection());

        $result = $this->calculator->getMilestoneProgress($milestone);

        $this->assertEquals(0.0, $result);
    }

    public function testGetMilestoneProgressWithAllCompletedTasks(): void
    {
        $task1 = $this->createTaskWithStatus(TaskStatus::COMPLETED);
        $task2 = $this->createTaskWithStatus(TaskStatus::COMPLETED);

        $milestone = $this->createMock(Milestone::class);
        $milestone->method('getTasks')->willReturn(new ArrayCollection([$task1, $task2]));

        $result = $this->calculator->getMilestoneProgress($milestone);

        $this->assertEquals(100.0, $result);
    }


    private function createTaskWithStatus(TaskStatus $status): Task
    {
        $task = $this->createMock(Task::class);
        $task->method('getStatusEnum')->willReturn($status);
        return $task;
    }
}
