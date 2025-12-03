<?php

namespace App\Tests\Form;

use App\Entity\Project;
use App\Form\ProjectType;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;

class ProjectTypeTest extends KernelTestCase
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
            'name' => 'Test Project Name',
            'responsible' => (string) $user->getId(),
        ];

        $model = new Project();
        $form = $this->formFactory->create(ProjectType::class, $model);

        $form->submit($formData);

        $this->assertTrue($form->isSynchronized());
        $this->assertEquals('Test Project Name', $model->getName());
        $this->assertNotNull($model->getResponsible());
        $this->assertEquals($user->getId(), $model->getResponsible()->getId());
    }

    public function testFormHasExpectedFields(): void
    {
        $form = $this->formFactory->create(ProjectType::class);

        $this->assertTrue($form->has('name'));
        $this->assertTrue($form->has('responsible'));
    }
}
