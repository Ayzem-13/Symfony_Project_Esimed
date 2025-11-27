<?php

namespace App\DataFixtures;

use App\Entity\Milestone;
use App\Entity\Project;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class MilestoneFixtures extends Fixture implements DependentFixtureInterface
{
    public const MILESTONE_REFERENCE_PREFIX = 'milestone_';

    public function getDependencies(): array
    {
        return [ProjectFixtures::class, UserFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $user = $this->getReference(UserFixtures::USER_REFERENCE_PREFIX . '0', User::class);

        $milestones = [
            [
                'label' => 'Sprint 1 - Authentication & Security',
                'plannedDeliveryDate' => new \DateTimeImmutable('+21 days'),
                'actualDeliveryDate' => null,
                'projectIndex' => 0,
            ],
            [
                'label' => 'Sprint 2 - User Interface Redesign',
                'plannedDeliveryDate' => new \DateTimeImmutable('+42 days'),
                'actualDeliveryDate' => null,
                'projectIndex' => 0,
            ],
            [
                'label' => 'Phase 1 - Core App Development',
                'plannedDeliveryDate' => new \DateTimeImmutable('+35 days'),
                'actualDeliveryDate' => null,
                'projectIndex' => 1,
            ],
            [
                'label' => 'Phase 2 - Testing & Optimization',
                'plannedDeliveryDate' => new \DateTimeImmutable('+70 days'),
                'actualDeliveryDate' => null,
                'projectIndex' => 1,
            ],
            [
                'label' => 'Wave 1 - Infrastructure Setup',
                'plannedDeliveryDate' => new \DateTimeImmutable('+28 days'),
                'actualDeliveryDate' => null,
                'projectIndex' => 2,
            ],
            [
                'label' => 'Wave 2 - Service Migration',
                'plannedDeliveryDate' => new \DateTimeImmutable('+56 days'),
                'actualDeliveryDate' => null,
                'projectIndex' => 2,
            ],
            [
                'label' => 'Release 1.0 - Payment Integration',
                'plannedDeliveryDate' => new \DateTimeImmutable('+49 days'),
                'actualDeliveryDate' => null,
                'projectIndex' => 3,
            ],
            [
                'label' => 'Version 1.0 - Dashboard MVP',
                'plannedDeliveryDate' => new \DateTimeImmutable('+63 days'),
                'actualDeliveryDate' => null,
                'projectIndex' => 4,
            ],
        ];

        foreach ($milestones as $index => $milestoneData) {
            $project = $this->getReference(
                ProjectFixtures::PROJECT_REFERENCE_PREFIX . $milestoneData['projectIndex'],
                Project::class
            );

            $milestone = new Milestone();
            $milestone->setLabel($milestoneData['label']);
            $milestone->setPlannedDeliveryDate($milestoneData['plannedDeliveryDate']);
            $milestone->setActualDeliveryDate($milestoneData['actualDeliveryDate']);
            $milestone->setProject($project);
            $milestone->setResponsible($user);

            $manager->persist($milestone);
            $this->addReference(self::MILESTONE_REFERENCE_PREFIX . $index, $milestone);
        }

        $manager->flush();
    }
}
