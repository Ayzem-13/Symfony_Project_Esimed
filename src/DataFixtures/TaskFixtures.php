<?php

namespace App\DataFixtures;

use App\Entity\Milestone;
use App\Entity\Requirement;
use App\Entity\Task;
use App\Entity\User;
use App\Enum\TaskStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TaskFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [MilestoneFixtures::class, RequirementFixtures::class, UserFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $user = $this->getReference(UserFixtures::USER_REFERENCE_PREFIX . '0', User::class);

        $tasks = [
            [
                'label' => 'Implement OAuth 2.0 integration',
                'description' => 'Setup OAuth providers and configure authentication flow',
                'workloadDays' => 5,
                'plannedStartDate' => new \DateTimeImmutable('+2 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 0,
                'requirementIndexes' => [0],
                'previousTask' => null,
            ],
            [
                'label' => 'Design responsive layouts',
                'description' => 'Create mobile-first responsive UI components',
                'workloadDays' => 4,
                'plannedStartDate' => new \DateTimeImmutable('+7 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 0,
                'requirementIndexes' => [1],
                'previousTask' => 0,
            ],
            [
                'label' => 'Build profile management module',
                'description' => 'Implement user profile CRUD with file upload',
                'workloadDays' => 3,
                'plannedStartDate' => new \DateTimeImmutable('+11 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::IN_PROGRESS,
                'milestoneIndex' => 1,
                'requirementIndexes' => [2],
                'previousTask' => 1,
            ],
            [
                'label' => 'Implement real-time sync',
                'description' => 'Setup WebSocket connection for data synchronization',
                'workloadDays' => 6,
                'plannedStartDate' => new \DateTimeImmutable('+3 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::COMPLETED,
                'milestoneIndex' => 2,
                'requirementIndexes' => [3],
                'previousTask' => null,
            ],
            [
                'label' => 'Add offline mode support',
                'description' => 'Implement local storage and sync mechanisms',
                'workloadDays' => 5,
                'plannedStartDate' => new \DateTimeImmutable('+9 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 2,
                'requirementIndexes' => [4],
                'previousTask' => 3,
            ],
            [
                'label' => 'Optimize page load performance',
                'description' => 'Implement lazy loading and caching strategies',
                'workloadDays' => 4,
                'plannedStartDate' => new \DateTimeImmutable('+14 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 3,
                'requirementIndexes' => [5],
                'previousTask' => 4,
            ],
            [
                'label' => 'Setup AWS infrastructure',
                'description' => 'Configure EC2, RDS, and S3 resources',
                'workloadDays' => 7,
                'plannedStartDate' => new \DateTimeImmutable('+1 day'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 4,
                'requirementIndexes' => [6],
                'previousTask' => null,
            ],
            [
                'label' => 'Migrate database schema',
                'description' => 'Transfer data and update schema to new cloud DB',
                'workloadDays' => 6,
                'plannedStartDate' => new \DateTimeImmutable('+6 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 5,
                'requirementIndexes' => [7],
                'previousTask' => 6,
            ],
            [
                'label' => 'Implement encryption layer',
                'description' => 'Add TLS and database encryption',
                'workloadDays' => 4,
                'plannedStartDate' => new \DateTimeImmutable('+8 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 4,
                'requirementIndexes' => [8],
                'previousTask' => 6,
            ],
            [
                'label' => 'Integrate payment providers',
                'description' => 'Connect Stripe, PayPal APIs and handle webhooks',
                'workloadDays' => 8,
                'plannedStartDate' => new \DateTimeImmutable('+5 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 6,
                'requirementIndexes' => [9],
                'previousTask' => null,
            ],
            [
                'label' => 'Develop transaction reporting',
                'description' => 'Create reports for transactions and refunds',
                'workloadDays' => 5,
                'plannedStartDate' => new \DateTimeImmutable('+12 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 6,
                'requirementIndexes' => [10],
                'previousTask' => 9,
            ],
            [
                'label' => 'Build interactive charts',
                'description' => 'Create data visualization components with drill-down',
                'workloadDays' => 5,
                'plannedStartDate' => new \DateTimeImmutable('+10 days'),
                'actualStartDate' => null,
                'status' => TaskStatus::PENDING,
                'milestoneIndex' => 7,
                'requirementIndexes' => [11],
                'previousTask' => null,
            ],
        ];

        $taskReferences = [];

        foreach ($tasks as $index => $taskData) {
            $milestone = $this->getReference(
                MilestoneFixtures::MILESTONE_REFERENCE_PREFIX . $taskData['milestoneIndex'],
                Milestone::class
            );

            $task = new Task();
            $task->setLabel($taskData['label']);
            $task->setDescription($taskData['description']);
            $task->setWorkloadDays($taskData['workloadDays']);
            $task->setPlannedStartDate($taskData['plannedStartDate']);
            $task->setActualStartDate($taskData['actualStartDate']);
            $task->setStatus($taskData['status']);
            $task->setMilestone($milestone);
            $task->setResponsible($user);

            if ($taskData['previousTask'] !== null) {
                $previousTask = $taskReferences[$taskData['previousTask']];
                $task->setPreviousTask($previousTask);
            }

            foreach ($taskData['requirementIndexes'] as $reqIndex) {
                $requirement = $this->getReference(
                    RequirementFixtures::REQUIREMENT_REFERENCE_PREFIX . $reqIndex,
                    Requirement::class
                );
                $task->addRequirement($requirement);
            }

            $manager->persist($task);
            $taskReferences[$index] = $task;
        }

        $manager->flush();
    }
}
