<?php

namespace App\Tests\Controller;

use App\Repository\ProjectRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;


final class MilestoneControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testIndex(): void
    {
        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);

        $this->client->request('GET', '/project/' . $project->getSlug() . '/milestone');

        self::assertResponseIsSuccessful();
        self::assertResponseStatusCodeSame(200);
    }

    public function testIndexNotFound(): void
    {
        $this->client->request('GET', '/project/non-existent-slug/milestone');

        self::assertResponseStatusCodeSame(404);
    }

    public function testEditNotFound(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);

        $this->client->request('GET', '/project/' . $project->getSlug() . '/milestone/00000000-0000-0000-0000-000000000000/edit');

        self::assertResponseStatusCodeSame(404);
    }

    public function testNew(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);

        $this->client->request('GET', '/project/' . $project->getSlug() . '/milestone/new');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Save', [
            'milestone[label]' => 'Test Milestone',
            'milestone[plannedDeliveryDate]' => '2025-12-31',
            'milestone[responsible]' => $user->getId(),
        ]);

        self::assertResponseRedirects('/project/' . $project->getSlug() . '/milestone');
    }

    public function testEdit(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        // Get a project with milestones
        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);
        $milestone = $project->getMilestones()->first();

        if (!$milestone) {
            self::markTestSkipped('No milestone found in database');
        }

        $this->client->request('GET', '/project/' . $project->getSlug() . '/milestone/' . $milestone->getId() . '/edit');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Update', [
            'milestone[label]' => 'Updated Milestone',
        ]);

        self::assertResponseRedirects('/project/' . $project->getSlug() . '/milestone');
    }

    public function testDelete(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);
        $milestone = $project->getMilestones()->first();

        if (!$milestone) {
            self::markTestSkipped('No milestone found in database');
        }

        $this->client->request('GET', '/project/' . $project->getSlug() . '/milestone/' . $milestone->getId());
        $this->client->submitForm('Delete', []);

        self::assertResponseRedirects('/project/' . $project->getSlug() . '/milestone');
    }
}
