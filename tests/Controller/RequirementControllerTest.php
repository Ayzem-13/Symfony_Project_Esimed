<?php

namespace App\Tests\Controller;

use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class RequirementControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testIndexWithValidProjectSlug(): void
    {
        $this->client->request('GET', '/project/customer-portal-redesign/requirement');

        self::assertResponseIsSuccessful();
        self::assertResponseStatusCodeSame(200);
    }

    public function testIndexWithInvalidProjectSlug(): void
    {
        $this->client->request('GET', '/project/non-existent-project/requirement');

        self::assertResponseStatusCodeSame(404);
    }
}
