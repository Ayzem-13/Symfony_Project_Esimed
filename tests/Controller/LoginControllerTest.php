<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class LoginControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testLoginPageIsAccessible(): void
    {
        $this->client->request('GET', '/login');

        self::assertResponseIsSuccessful();
        self::assertResponseStatusCodeSame(200);
        self::assertStringContainsString('login', $this->client->getResponse()->getContent());
    }

    public function testLoginPageDisplaysForm(): void
    {
        $this->client->request('GET', '/login');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('username', $this->client->getResponse()->getContent());
        self::assertStringContainsString('password', $this->client->getResponse()->getContent());
    }
}
