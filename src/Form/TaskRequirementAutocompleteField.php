<?php

namespace App\Form;

use App\Entity\Requirement;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\Autocomplete\Form\AsEntityAutocompleteField;
use Symfony\UX\Autocomplete\Form\BaseEntityAutocompleteType;

#[AsEntityAutocompleteField]
class TaskRequirementAutocompleteField extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'class' => Requirement::class,
            'placeholder' => 'form.select_requirements',
            'multiple' => true,
            'choice_label' => function (Requirement $req): string {
                $desc = $req->getDescription();
                return substr($desc, 0, 100) . (strlen($desc) > 100 ? '...' : '');
            },
            'searchable_fields' => ['description'],
            'query_builder' => function (Options $options) {
                return function (EntityRepository $er) use ($options): QueryBuilder {
                    $qb = $er->createQueryBuilder('r');

                    // Filter by project if specified
                    $projectId = $options['extra_options']['project_id'] ?? null;
                    if ($projectId) {
                        $qb->andWhere('r.project = :projectId')
                            ->setParameter('projectId', $projectId);
                    }

                    $qb->orderBy('r.description', 'ASC');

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
