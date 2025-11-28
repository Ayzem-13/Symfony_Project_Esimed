<?php

namespace App\Tests\Controller;

use App\Repository\MilestoneRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class TaskControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testIndexWithValidMilestoneId(): void
    {
        $milestoneRepository = static::getContainer()->get(MilestoneRepository::class);
        $milestone = $milestoneRepository->findOneBy([], ['id' => 'ASC']);

        if (!$milestone) {
            self::markTestSkipped('No milestone found in database');
        }

        $this->client->request('GET', '/milestone/' . $milestone->getId() . '/task');

        self::assertResponseIsSuccessful();
        self::assertResponseStatusCodeSame(200);
    }

    public function testIndexWithInvalidMilestoneId(): void
    {
        $this->client->request('GET', '/milestone/00000000-0000-0000-0000-000000000000/task');

        self::assertResponseStatusCodeSame(404);
    }
}
