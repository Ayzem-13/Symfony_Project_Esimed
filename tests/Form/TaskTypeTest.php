<?php

namespace App\Tests\Form;

use App\Entity\Task;
use App\Enum\TaskStatus;
use App\Form\TaskType;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;

class TaskTypeTest extends KernelTestCase
{
    private FormFactoryInterface $formFactory;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->formFactory = static::getContainer()->get(FormFactoryInterface::class);
    }

    public function testSubmitValidData(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);

        $formData = [
            'label' => 'Test Task',
            'description' => 'Test task description',
            'workloadDays' => 5,
            'plannedStartDate' => '2025-12-01',
            'actualStartDate' => null,
            'status' => TaskStatus::PENDING->value,
            'responsible' => (string) $user->getId(),
            'previousTask' => null,
            'requirements' => [],
        ];

        $model = new Task();
        $form = $this->formFactory->create(TaskType::class, $model);

        $form->submit($formData);

        $this->assertTrue($form->isSynchronized());
        $this->assertEquals('Test Task', $model->getLabel());
        $this->assertEquals('Test task description', $model->getDescription());
        $this->assertEquals(5, $model->getWorkloadDays());
        $this->assertEquals('2025-12-01', $model->getPlannedStartDate()->format('Y-m-d'));
        $this->assertNull($model->getActualStartDate());
        $this->assertEquals(TaskStatus::PENDING->value, $model->getStatus());
        $this->assertNotNull($model->getResponsible());
        $this->assertEquals($user->getId(), $model->getResponsible()->getId());
    }

    public function testSubmitWithActualStartDate(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);

        $formData = [
            'label' => 'In Progress Task',
            'description' => 'This task is in progress',
            'workloadDays' => 3,
            'plannedStartDate' => '2025-12-01',
            'actualStartDate' => '2025-12-02',
            'status' => TaskStatus::IN_PROGRESS->value,
            'responsible' => (string) $user->getId(),
            'previousTask' => null,
            'requirements' => [],
        ];

        $model = new Task();
        $form = $this->formFactory->create(TaskType::class, $model);

        $form->submit($formData);

        $this->assertTrue($form->isSynchronized());
        $this->assertEquals('In Progress Task', $model->getLabel());
        $this->assertEquals('2025-12-01', $model->getPlannedStartDate()->format('Y-m-d'));
        $this->assertEquals('2025-12-02', $model->getActualStartDate()->format('Y-m-d'));
        $this->assertEquals(TaskStatus::IN_PROGRESS->value, $model->getStatus());
    }

    public function testFormHasExpectedFields(): void
    {
        $form = $this->formFactory->create(TaskType::class);

        $this->assertTrue($form->has('label'));
        $this->assertTrue($form->has('description'));
        $this->assertTrue($form->has('workloadDays'));
        $this->assertTrue($form->has('plannedStartDate'));
        $this->assertTrue($form->has('actualStartDate'));
        $this->assertTrue($form->has('status'));
        $this->assertTrue($form->has('responsible'));
        $this->assertTrue($form->has('previousTask'));
        $this->assertTrue($form->has('requirements'));
    }
}
