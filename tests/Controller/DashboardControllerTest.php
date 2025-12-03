<?php

namespace App\Tests\Controller;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DashboardControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = DashboardControllerTest::createClient();

        $userRepository = DashboardControllerTest::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);
        $client->loginUser($user);

        $client->request('GET', '/dashboard');

        self::assertResponseIsSuccessful();
    }
}
