<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public const USER_REFERENCE_PREFIX = 'user_';
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {

    }

    public function load(ObjectManager $manager): void
    {
        $users = [
            [
                'email' => 'pierre.dupont@example.com',
                'firstName' => 'Pierre',
                'lastName' => 'Dupont',
                'password' => 'password123',
            ],
            [
                'email' => 'charle.daw@example.com',
                'firstName' => 'Charles',
                'lastName' => 'Daw',
                'password' => 'password123',
            ]
        ];

        foreach ($users as $index => $userData) {
            $user = new User();
            $user->setEmail($userData['email']);
            $user->setFirstName($userData['firstName']);
            $user->setLastName($userData['lastName']);
            $user->setPassword($this->passwordHasher->hashPassword($user, $userData['password']));

            $manager->persist($user);
            $this->addReference(self::USER_REFERENCE_PREFIX . $index, $user);
        }

        $manager->flush();
    }
}
