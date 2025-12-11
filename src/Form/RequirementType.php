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
            ->add('description', TextareaType::class, [
                'label' => 'requirement.description',
            ])
            ->add('type', EnumType::class, [
                'class' => RequirementTypeEnum::class,
                'choice_label' => fn(RequirementTypeEnum $choice) => match($choice) {
                    RequirementTypeEnum::FUNCTIONAL => 'form.functional',
                    RequirementTypeEnum::NON_FUNCTIONAL => 'form.non_functional',
                },
                'placeholder' => 'form.choose_type',
                'label' => 'requirement.type',
            ])
            ->add('category', EnumType::class, [
                'class' => RequirementCategory::class,
                'choice_label' => fn(RequirementCategory $choice) => match($choice) {
                    RequirementCategory::DATA => 'form.data',
                    RequirementCategory::PERFORMANCE => 'form.performance',
                    RequirementCategory::USER_INTERFACE => 'form.user_interface',
                    RequirementCategory::QUALITY => 'form.quality',
                    RequirementCategory::SERVICES => 'form.services',
                },
                'placeholder' => 'form.choose_category',
                'required' => false,
                'label' => 'requirement.category',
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
