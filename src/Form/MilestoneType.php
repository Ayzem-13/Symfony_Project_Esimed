<?php

namespace App\Form;

use App\Entity\Milestone;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MilestoneType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('label', TextType::class, [
                'label' => 'milestone.label',
            ])
            ->add('plannedDeliveryDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'label' => 'milestone.planned_delivery_date',
            ])
            ->add('actualDeliveryDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
                'label' => 'milestone.actual_delivery_date',
            ])
            ->add('responsible', EntityType::class, [
                'class' => User::class,
                'choice_label' => fn(User $user) => $user->getEmail() . ' (' . $user->getFirstName() . ' ' . $user->getLastName() . ')',
                'placeholder' => 'form.select_user',
                'autocomplete' => true,
                'label' => 'milestone.responsible',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Milestone::class,
        ]);
    }
}
