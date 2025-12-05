<?php

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Enum\TaskStatus;
use App\Factory\MilestoneFactory;
use App\Factory\TaskFactory;
use Zenstruck\Foundry\Test\Factories;

class TaskApiTest extends ApiTestCase
{
    use Factories;

    protected static ?bool $alwaysBootKernel = true;

    public function testGetMilestoneTasks(): void
    {
        $milestone = MilestoneFactory::createOne();
        TaskFactory::createMany(3, ['milestone' => $milestone]);

        $response = static::createClient()->request('GET', '/api/milestones/' . $milestone->getId() . '/tasks');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertCount(3, $response->toArray()['member']);
    }

    public function testGetTask(): void
    {
        $task = TaskFactory::createOne();

        static::createClient()->request('GET', '/api/tasks/' . $task->getId());

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertJsonContains([
            'label' => $task->getLabel(),
        ]);
    }

    public function testStartTask(): void
    {
        $task = TaskFactory::createOne(['status' => TaskStatus::PENDING]);

        static::createClient()->request('POST', '/api/tasks/' . $task->getId() . '/start');

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            'status' => 'in_progress',
        ]);
    }

    public function testCompleteTask(): void
    {
        $task = TaskFactory::createOne(['status' => TaskStatus::IN_PROGRESS]);

        static::createClient()->request('POST', '/api/tasks/' . $task->getId() . '/complete');

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            'status' => 'completed',
        ]);
    }
}
