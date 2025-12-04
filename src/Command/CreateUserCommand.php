<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Console\Input\ArgvInput;
#[AsCommand(
    name: 'app:create-user',
    description: 'Creates a new user',
)]
class CreateUserCommand
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function __invoke(
        OutputInterface $output,
        #[Argument('The email of the user')] ?string $email = null,
        #[Argument('The password of the user')] ?string $password = null,
        #[Argument('The first name of the user')] ?string $firstName = null,
        #[Argument('The last name of the user')] ?string $lastName = null,
    ): int {
        $io = new SymfonyStyle(new ArgvInput(), $output);

        // Ask for missing arguments interactively
        if (!$email) {
            $email = $io->ask('Email');
        }
        if (!$password) {
            $password = $io->askHidden('Password');
        }
        if (!$firstName) {
            $firstName = $io->ask('First name');
        }
        if (!$lastName) {
            $lastName = $io->ask('Last name');
        }

        $user = new User();
        $user->setEmail($email);
        $user->setFirstName($firstName);
        $user->setLastName($lastName);
        $user->setPassword($this->passwordHasher->hashPassword($user, $password));

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $io->success("User $email created!");

        return Command::SUCCESS;
    }
}
