<?php

namespace App\DataFixtures;

use App\Entity\Project;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ProjectFixtures extends Fixture implements DependentFixtureInterface
{
    public const PROJECT_REFERENCE_PREFIX = 'project_';

    public function load(ObjectManager $manager): void
    {
        $user = $this->getReference(UserFixtures::USER_REFERENCE_PREFIX . '0', User::class);

        $projects = [
            'Customer Portal Redesign',
            'Mobile App Development',
            'Cloud Migration Initiative',
            'Payment Gateway Integration',
            'Analytics Dashboard'
        ];

        foreach ($projects as $index => $name) {
            $project = new Project();
            $project->setName($name);
            $project->setSlug($this->generateSlug($name));
            $project->setResponsible($user);
            $project->setCreatedAt(new \DateTimeImmutable());
            $project->setUpdatedAt(new \DateTimeImmutable());

            $manager->persist($project);
            $this->addReference(self::PROJECT_REFERENCE_PREFIX . $index, $project);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }

    private function generateSlug(string $name): string
    {
        return strtolower(
            trim(
                preg_replace('/[^a-zA-Z0-9]+/', '-', $name),
                '-'
            )
        );
    }
}
