<?php

namespace App\Tests\Form;

use App\Entity\Requirement;
use App\Enum\RequirementCategory;
use App\Enum\RequirementType as RequirementTypeEnum;
use App\Form\RequirementType;
use Symfony\Component\Form\Test\TypeTestCase;

class RequirementTypeTest extends TypeTestCase
{
    public function testSubmitValidData(): void
    {
        $formData = [
            'description' => 'Test requirement description',
            'type' => RequirementTypeEnum::FUNCTIONAL->value,
            'category' => RequirementCategory::USER_INTERFACE->value,
        ];

        $model = new Requirement();
        $form = $this->factory->create(RequirementType::class, $model);

        $expected = new Requirement();
        $expected->setDescription('Test requirement description');
        $expected->setType(RequirementTypeEnum::FUNCTIONAL);
        $expected->setCategory(RequirementCategory::USER_INTERFACE);

        $form->submit($formData);

        $this->assertTrue($form->isSynchronized());
        $this->assertEquals($expected->getDescription(), $model->getDescription());
        $this->assertEquals($expected->getType(), $model->getType());
        $this->assertEquals($expected->getCategory(), $model->getCategory());
    }

    public function testSubmitWithoutCategory(): void
    {
        $formData = [
            'description' => 'Test requirement without category',
            'type' => RequirementTypeEnum::NON_FUNCTIONAL->value,
            'category' => null,
        ];

        $model = new Requirement();
        $form = $this->factory->create(RequirementType::class, $model);

        $form->submit($formData);

        $this->assertTrue($form->isSynchronized());
        $this->assertEquals('Test requirement without category', $model->getDescription());
        $this->assertEquals(RequirementTypeEnum::NON_FUNCTIONAL, $model->getType());
        $this->assertNull($model->getCategory());
    }

    public function testFormHasExpectedFields(): void
    {
        $form = $this->factory->create(RequirementType::class);

        $this->assertTrue($form->has('description'));
        $this->assertTrue($form->has('type'));
        $this->assertTrue($form->has('category'));
    }
}
