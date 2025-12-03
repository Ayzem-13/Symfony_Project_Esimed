<?php

namespace App\Tests\Form;

use App\Entity\Milestone;
use App\Form\MilestoneType;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;

class MilestoneTypeTest extends KernelTestCase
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
            'label' => 'Sprint 1',
            'plannedDeliveryDate' => '2025-12-31',
            'actualDeliveryDate' => null,
            'responsible' => (string) $user->getId(),
        ];

        $model = new Milestone();
        $form = $this->formFactory->create(MilestoneType::class, $model);

        $form->submit($formData);

        $this->assertTrue($form->isSynchronized());
        $this->assertEquals('Sprint 1', $model->getLabel());
        $this->assertInstanceOf(\DateTimeImmutable::class, $model->getPlannedDeliveryDate());
        $this->assertEquals('2025-12-31', $model->getPlannedDeliveryDate()->format('Y-m-d'));
        $this->assertNull($model->getActualDeliveryDate());
        $this->assertNotNull($model->getResponsible());
        $this->assertEquals($user->getId(), $model->getResponsible()->getId());
    }

    public function testSubmitWithActualDeliveryDate(): void
    {
        $userRepository = static::getContainer()->get(UserRepository::class);
        $user = $userRepository->findOneBy([]);

        $formData = [
            'label' => 'Sprint 2',
            'plannedDeliveryDate' => '2025-12-15',
            'actualDeliveryDate' => '2025-12-18',
            'responsible' => (string) $user->getId(),
        ];

        $model = new Milestone();
        $form = $this->formFactory->create(MilestoneType::class, $model);

        $form->submit($formData);

        $this->assertTrue($form->isSynchronized());
        $this->assertEquals('Sprint 2', $model->getLabel());
        $this->assertEquals('2025-12-15', $model->getPlannedDeliveryDate()->format('Y-m-d'));
        $this->assertEquals('2025-12-18', $model->getActualDeliveryDate()->format('Y-m-d'));
    }

    public function testFormHasExpectedFields(): void
    {
        $form = $this->formFactory->create(MilestoneType::class);

        $this->assertTrue($form->has('label'));
        $this->assertTrue($form->has('plannedDeliveryDate'));
        $this->assertTrue($form->has('actualDeliveryDate'));
        $this->assertTrue($form->has('responsible'));
    }
}
