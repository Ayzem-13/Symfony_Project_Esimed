<?php

namespace App\Tests\Controller;

use App\Repository\ProjectRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class RequirementControllerTest extends WebTestCase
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

        $this->client->request('GET', '/project/' . $project->getSlug() . '/requirement');

        self::assertResponseIsSuccessful();
        self::assertResponseStatusCodeSame(200);
    }

    public function testIndexNotFound(): void
    {
        $this->client->request('GET', '/project/non-existent-slug/requirement');

        self::assertResponseStatusCodeSame(404);
    }

    public function testEditNotFound(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);

        $this->client->request('GET', '/project/' . $project->getSlug() . '/requirement/00000000-0000-0000-0000-000000000000/edit');

        self::assertResponseStatusCodeSame(404);
    }

    public function testNew(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);

        $this->client->request('GET', '/project/' . $project->getSlug() . '/requirement/new');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Save', [
            'requirement[description]' => 'Test requirement description',
            'requirement[type]' => 'functional',
        ]);

        self::assertResponseRedirects('/project/' . $project->getSlug() . '/requirement');
    }

    public function testEdit(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        // Get a project with requirements
        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);
        $requirement = $project->getRequirements()->first();

        if (!$requirement) {
            self::markTestSkipped('No requirement found in database');
        }

        $this->client->request('GET', '/project/' . $project->getSlug() . '/requirement/' . $requirement->getId() . '/edit');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Update', [
            'requirement[description]' => 'Updated description',
        ]);

        self::assertResponseRedirects('/project/' . $project->getSlug() . '/requirement');
    }

    public function testDelete(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $this->client->loginUser($user);

        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);
        $requirement = $project->getRequirements()->first();

        if (!$requirement) {
            self::markTestSkipped('No requirement found in database');
        }

        $this->client->request('GET', '/project/' . $project->getSlug() . '/requirement/' . $requirement->getId());
        $this->client->submitForm('Delete', []);

        self::assertResponseRedirects('/project/' . $project->getSlug() . '/requirement');
    }
}
