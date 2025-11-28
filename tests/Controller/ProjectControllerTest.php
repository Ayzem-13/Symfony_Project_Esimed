<?php

namespace App\Tests\Controller;

use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class ProjectControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testIndex(): void
    {
        $this->client->request('GET', '/project');

        self::assertResponseIsSuccessful();
        self::assertResponseStatusCodeSame(200);
        self::assertStringContainsString('project', $this->client->getResponse()->getContent());
    }

    public function testShowWithValidSlug(): void
    {
        $this->client->request('GET', '/project/customer-portal-redesign');

        self::assertResponseIsSuccessful();
        self::assertResponseStatusCodeSame(200);
    }

    public function testShowWithInvalidSlug(): void
    {
        $this->client->request('GET', '/project/non-existent-project');

        self::assertResponseStatusCodeSame(404);
    }
}
