<?php

namespace App\Form;

use App\Entity\Requirement;
use App\Enum\RequirementType as RequirementTypeEnum;
use App\Enum\RequirementCategory;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RequirementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('description', TextareaType::class)
            ->add('type', EnumType::class, [
                'class' => RequirementTypeEnum::class,
                'choice_label' => fn(RequirementTypeEnum $choice) => match($choice) {
                    RequirementTypeEnum::FUNCTIONAL => 'Functional',
                    RequirementTypeEnum::NON_FUNCTIONAL => 'Non-functional',
                },
                'placeholder' => 'Choose a type',
            ])
            ->add('category', EnumType::class, [
                'class' => RequirementCategory::class,
                'choice_label' => fn(RequirementCategory $choice) => match($choice) {
                    RequirementCategory::DATA => 'Data',
                    RequirementCategory::PERFORMANCE => 'Performance',
                    RequirementCategory::USER_INTERFACE => 'User Interface',
                    RequirementCategory::QUALITY => 'Quality',
                    RequirementCategory::SERVICES => 'Services',
                },
                'placeholder' => 'Choose a category',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Requirement::class,
        ]);
    }
}
