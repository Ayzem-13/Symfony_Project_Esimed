<?php

namespace App\Tests\Service;

use App\Entity\Project;
use App\Entity\Requirement;
use App\Entity\Task;
use App\Enum\TaskStatus;
use App\Service\RequirementCoverageService;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

class RequirementCoverageServiceTest extends TestCase
{
    private RequirementCoverageService $service;

    protected function setUp(): void
    {
        $this->service = new RequirementCoverageService();
    }

    public function testGetCoverageRateWithNoRequirements(): void
    {
        $project = $this->createMock(Project::class);
        $project->method('getRequirements')->willReturn(new ArrayCollection());

        $this->assertEquals(0.0, $this->service->getCoverageRate($project));
    }

    public function testGetCoverageRate(): void
    {
        $task1 = $this->createMock(Task::class);
        $task1->method('getStatusEnum')->willReturn(TaskStatus::COMPLETED);

        $requirement1 = $this->createMock(Requirement::class);
        $requirement1->method('getTasks')->willReturn(new ArrayCollection([$task1]));

        $task2 = $this->createMock(Task::class);
        $task2->method('getStatusEnum')->willReturn(TaskStatus::IN_PROGRESS);

        $requirement2 = $this->createMock(Requirement::class);
        $requirement2->method('getTasks')->willReturn(new ArrayCollection([$task2]));

        $project = $this->createMock(Project::class);
        $project->method('getRequirements')->willReturn(new ArrayCollection([$requirement1, $requirement2]));

        $this->assertEquals(50.0, $this->service->getCoverageRate($project));
    }
}
