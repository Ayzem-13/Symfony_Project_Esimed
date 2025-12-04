<?php

namespace App\Form;

use App\Entity\Task;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\Autocomplete\Form\AsEntityAutocompleteField;
use Symfony\UX\Autocomplete\Form\BaseEntityAutocompleteType;

#[AsEntityAutocompleteField]
class TaskAutocompleteField extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'class' => Task::class,
            'placeholder' => 'Select a previous task',
            'choice_label' => 'label',
            'searchable_fields' => ['label', 'description'],
            'query_builder' => function (Options $options) {
                return function (EntityRepository $er) use ($options): QueryBuilder {
                    $qb = $er->createQueryBuilder('t');

                    // Exclude current task and its children
                    $excludedTasks = $options['extra_options']['excluded_tasks'] ?? [];
                    if (!empty($excludedTasks)) {
                        $qb->andWhere($qb->expr()->notIn('t.id', ':excludedTasks'))
                            ->setParameter('excludedTasks', $excludedTasks);
                    }

                    // Filter by milestone if specified
                    $milestoneId = $options['extra_options']['milestone_id'] ?? null;
                    if ($milestoneId) {
                        $qb->andWhere('t.milestone = :milestoneId')
                            ->setParameter('milestoneId', $milestoneId);
                    }

                    $qb->orderBy('t.label', 'ASC');

                    return $qb;
                };
            },
        ]);
    }

    public function getParent(): string
    {
        return BaseEntityAutocompleteType::class;
    }
}
