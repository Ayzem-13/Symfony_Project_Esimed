<?php

namespace App\Tests\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;

class CreateUserCommandTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
    }

    protected function tearDown(): void
    {
        // Clean up test users
        $testUser = $this->entityManager->getRepository(User::class)->findOneBy(['email' => 'test@command.com']);
        if ($testUser) {
            $this->entityManager->remove($testUser);
            $this->entityManager->flush();
        }

        parent::tearDown();
    }

    public function testExecuteWithAllArguments(): void
    {
        $application = new Application(self::$kernel);

        $command = $application->find('app:create-user');
        $commandTester = new CommandTester($command);
        $commandTester->execute([
            'email' => 'test@command.com',
            'password' => 'password123',
            'first-name' => 'Test',
            'last-name' => 'User',
        ]);

        $commandTester->assertCommandIsSuccessful();

        $output = $commandTester->getDisplay();
        $this->assertStringContainsString('created', $output);

        // Verify user was created in database
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['email' => 'test@command.com']);
        $this->assertNotNull($user);
        $this->assertSame('Test', $user->getFirstName());
        $this->assertSame('User', $user->getLastName());
    }
}
