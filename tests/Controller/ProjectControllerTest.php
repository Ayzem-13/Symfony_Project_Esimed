<?php

namespace App\Tests\Controller;

use App\Repository\ProjectRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;


final class ProjectControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    private function getProjectSlug(): string
    {
        $projectRepository = static::getContainer()->get(ProjectRepository::class);
        $project = $projectRepository->findOneBy([]);
        return $project->getSlug();
    }

    private function getUser(): \App\Entity\User
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        return $userRepository->findOneBy(['email' => 'pierre.dupont@example.com']);
    }

    public function testIndex(): void
    {
        $this->client->request('GET', '/project');

        self::assertResponseIsSuccessful();
    }

    public function testShow(): void
    {
        $slug = $this->getProjectSlug();
        $this->client->request('GET', '/project/' . $slug);

        self::assertResponseIsSuccessful();
        self::assertResponseStatusCodeSame(200);
    }

    public function testShowNotFound(): void
    {
        $this->client->request('GET', '/project/non-existent-slug');

        self::assertResponseStatusCodeSame(404);
    }

    public function testEditNotFound(): void
    {
        $user = $this->getUser();
        $this->client->loginUser($user);

        $this->client->request('GET', '/project/non-existent-slug/edit');

        self::assertResponseStatusCodeSame(404);
    }

    public function testNewRequiresAuth(): void
    {
        $this->client->request('GET', '/project/new');

        self::assertResponseRedirects('/login');
    }

    public function testNew(): void
    {
        $user = $this->getUser();
        $this->client->loginUser($user);

        $this->client->request('GET', '/project/new');
        self::assertResponseIsSuccessful();

        $projectName = 'New Project ' . uniqid();
        $this->client->submitForm('Save', [
            'project[name]' => $projectName,
            'project[responsible]' => $user->getId(),
        ]);

        self::assertResponseRedirects('/project');
    }

    public function testEdit(): void
    {
        $user = $this->getUser();
        $this->client->loginUser($user);

        $slug = $this->getProjectSlug();
        $this->client->request('GET', '/project/' . $slug . '/edit');
        self::assertResponseIsSuccessful();

        $this->client->submitForm('Update', [
            'project[name]' => 'Updated Project Name',
        ]);

        self::assertResponseRedirects('/project');
    }

    public function testDelete(): void
    {
        $user = $this->getUser();
        $this->client->loginUser($user);

        $slug = $this->getProjectSlug();
        $this->client->request('GET', '/project/' . $slug);
        $this->client->submitForm('Delete', []);

        self::assertResponseRedirects('/project');
    }
}
