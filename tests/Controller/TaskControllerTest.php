<?php

namespace App\Tests\Controller;

use App\Enum\TaskStatus;
use App\Repository\MilestoneRepository;
use App\Repository\TaskRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class TaskControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testIndex(): void
    {
        $milestoneRepository = static::getContainer()->get(MilestoneRepository::class);
        $milestone = $milestoneRepository->findOneBy([]);

        if (!$milestone) {
            self::markTestSkipped('No milestone found in database');
        }

        $this->client->request('GET', '/milestone/' . $milestone->getId() . '/task');

        self::assertResponseIsSuccessful();
        self::assertResponseStatusCodeSame(200);
    }

    public function testIndexNotFound(): void
    {
        $this->client->request('GET', '/milestone/00000000-0000-0000-0000-000000000000/task');

        self::assertResponseStatusCodeSame(404);
    }

    public function testEditNotFound(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $milestoneRepository = static::getContainer()->get(MilestoneRepository::class);
        $milestone = $milestoneRepository->findOneBy([]);

        if (!$milestone) {
            self::markTestSkipped('No milestone found in database');
        }

        $this->client->request('GET', '/milestone/' . $milestone->getId() . '/task/00000000-0000-0000-0000-000000000000/edit');

        self::assertResponseStatusCodeSame(404);
    }

    public function testNew(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $milestoneRepository = static::getContainer()->get(MilestoneRepository::class);
        $milestone = $milestoneRepository->findOneBy([]);

        if (!$milestone) {
            self::markTestSkipped('No milestone found in database');
        }

        $this->client->request('GET', '/milestone/' . $milestone->getId() . '/task/new');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Save', [
            'task[label]' => 'Test Task',
            'task[description]' => 'Test task description',
            'task[workloadDays]' => 5,
            'task[plannedStartDate]' => '2025-01-15',
            'task[responsible]' => $user->getId(),
        ]);

        self::assertResponseRedirects('/milestone/' . $milestone->getId() . '/task');
    }

    public function testEdit(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $taskRepository = static::getContainer()->get(TaskRepository::class);
        $task = $taskRepository->findOneBy([]);

        if (!$task) {
            self::markTestSkipped('No task found in database');
        }

        $milestone = $task->getMilestone();

        $this->client->request('GET', '/milestone/' . $milestone->getId() . '/task/' . $task->getId() . '/edit');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Update', [
            'task[label]' => 'Updated Task',
        ]);

        self::assertResponseRedirects('/milestone/' . $milestone->getId() . '/task');
    }

    public function testStartTask(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $taskRepository = static::getContainer()->get(TaskRepository::class);
        $task = $taskRepository->findOneBy(['status' => TaskStatus::PENDING]);

        if (!$task) {
            self::markTestSkipped('No pending task found in database');
        }

        $milestone = $task->getMilestone();
        $this->client->request('POST', '/milestone/' . $milestone->getId() . '/task/' . $task->getId() . '/transition/start');
        self::assertResponseRedirects('/milestone/' . $milestone->getId() . '/task');
    }

    public function testDelete(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $taskRepository = static::getContainer()->get(TaskRepository::class);
        $task = $taskRepository->findOneBy([]);

        if (!$task) {
            self::markTestSkipped('No task found in database');
        }

        $milestone = $task->getMilestone();

        $this->client->request('GET', '/milestone/' . $milestone->getId() . '/task/' . $task->getId());
        $this->client->submitForm('Delete', []);

        self::assertResponseRedirects('/milestone/' . $milestone->getId() . '/task');
    }
}
