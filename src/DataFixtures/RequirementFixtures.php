<?php

namespace App\DataFixtures;

use App\Entity\Project;
use App\Entity\Requirement;
use App\Enum\RequirementType;
use App\Enum\RequirementCategory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class RequirementFixtures extends Fixture implements DependentFixtureInterface
{
    public const REQUIREMENT_REFERENCE_PREFIX = 'requirement_';

    public function getDependencies(): array
    {
        return [ProjectFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $requirements = [
            [
                'description' => 'Implement single sign-on with OAuth 2.0 integration',
                'type' => RequirementType::FUNCTIONAL,
                'category' => null,
                'projectIndex' => 0,
            ],
            [
                'description' => 'Responsive design supporting mobile, tablet and desktop',
                'type' => RequirementType::NON_FUNCTIONAL,
                'category' => RequirementCategory::USER_INTERFACE,
                'projectIndex' => 0,
            ],
            [
                'description' => 'User profile management with avatar upload',
                'type' => RequirementType::FUNCTIONAL,
                'category' => null,
                'projectIndex' => 0,
            ],
            [
                'description' => 'Real-time data synchronization across devices',
                'type' => RequirementType::FUNCTIONAL,
                'category' => null,
                'projectIndex' => 1,
            ],
            [
                'description' => 'Application must support offline mode',
                'type' => RequirementType::NON_FUNCTIONAL,
                'category' => RequirementCategory::QUALITY,
                'projectIndex' => 1,
            ],
            [
                'description' => 'Page load time must not exceed 2 seconds',
                'type' => RequirementType::NON_FUNCTIONAL,
                'category' => RequirementCategory::PERFORMANCE,
                'projectIndex' => 1,
            ],
            [
                'description' => 'Migrate all services to AWS infrastructure',
                'type' => RequirementType::FUNCTIONAL,
                'category' => null,
                'projectIndex' => 2,
            ],
            [
                'description' => 'Ensure 99.9% uptime SLA',
                'type' => RequirementType::NON_FUNCTIONAL,
                'category' => RequirementCategory::QUALITY,
                'projectIndex' => 2,
            ],
            [
                'description' => 'All data must be encrypted in transit and at rest',
                'type' => RequirementType::NON_FUNCTIONAL,
                'category' => RequirementCategory::DATA,
                'projectIndex' => 2,
            ],
            [
                'description' => 'Support multiple payment methods (credit card, PayPal, Stripe)',
                'type' => RequirementType::FUNCTIONAL,
                'category' => null,
                'projectIndex' => 3,
            ],
            [
                'description' => 'PCI DSS compliance for payment processing',
                'type' => RequirementType::NON_FUNCTIONAL,
                'category' => RequirementCategory::DATA,
                'projectIndex' => 3,
            ],
            [
                'description' => 'Interactive charts with drill-down capabilities',
                'type' => RequirementType::FUNCTIONAL,
                'category' => null,
                'projectIndex' => 4,
            ],
            [
                'description' => 'Export reports in PDF and Excel formats',
                'type' => RequirementType::FUNCTIONAL,
                'category' => null,
                'projectIndex' => 4,
            ],
        ];

        foreach ($requirements as $index => $requirementData) {
            $project = $this->getReference(
                ProjectFixtures::PROJECT_REFERENCE_PREFIX . $requirementData['projectIndex'],
                Project::class
            );

            $requirement = new Requirement();
            $requirement->setDescription($requirementData['description']);
            $requirement->setType($requirementData['type']);
            $requirement->setCategory($requirementData['category']);
            $requirement->setProject($project);
            $requirement->setCreatedAt(new \DateTimeImmutable());
            $requirement->setUpdatedAt(new \DateTimeImmutable());

            $manager->persist($requirement);
            $this->addReference(self::REQUIREMENT_REFERENCE_PREFIX . $index, $requirement);
        }

        $manager->flush();
    }
}
