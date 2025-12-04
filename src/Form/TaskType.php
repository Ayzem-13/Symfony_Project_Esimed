<?php

namespace App\Form;

use App\Entity\Task;
use App\Entity\User;
use App\Entity\Requirement;
use App\Enum\TaskStatus;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var Task|null $task */
        $task = $builder->getData();

        // Collect IDs to exclude
        $excludedTaskIds = [];
        if ($task && $task->getId()) {
            $excludedTaskIds = $this->collectExcludedTaskIds($task);
        }

        // Get the milestone ID
        $milestoneId = null;
        if ($task && $task->getMilestone()) {
            $milestoneId = (string) $task->getMilestone()->getId();
        }

        $builder
            ->add('label', TextType::class, [
                'attr' => ['class' => 'form-control'],
            ])
            ->add('description', TextareaType::class, [
                'attr' => ['class' => 'form-control', 'rows' => 4],
            ])
            ->add('workloadDays', IntegerType::class, [
                'attr' => ['class' => 'form-control', 'min' => 1],
            ])
            ->add('plannedStartDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('actualStartDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('status', ChoiceType::class, [
                'choices' => [
                    TaskStatus::PENDING->getLabel() => TaskStatus::PENDING->value,
                    TaskStatus::IN_PROGRESS->getLabel() => TaskStatus::IN_PROGRESS->value,
                    TaskStatus::COMPLETED->getLabel() => TaskStatus::COMPLETED->value,
                ],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('responsible', EntityType::class, [
                'class' => User::class,
                'choice_label' => fn(User $user) => $user->getEmail() . ' (' . $user->getFirstName() . ' ' . $user->getLastName() . ')',
                'placeholder' => 'Select a user',
                'autocomplete' => true,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('previousTask', TaskAutocompleteField::class, [
                'required' => false,
                'extra_options' => [
                    'excluded_tasks' => $excludedTaskIds,
                    'milestone_id' => $milestoneId,
                ],
            ])
            ->add('requirements', EntityType::class, [
                'class' => Requirement::class,
                'choice_label' => fn(Requirement $req) => substr($req->getDescription(), 0, 100) . (strlen($req->getDescription()) > 100 ? '...' : ''),
                'placeholder' => 'Select requirements',
                'multiple' => true,
                'autocomplete' => true,
                'attr' => ['class' => 'form-control'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Task::class,
        ]);
    }

    /**
     * Recursively collects IDs of the task and all its children (nextTasks).
     *
     * @return string[]
     */
    private function collectExcludedTaskIds(Task $task): array
    {
        $ids = [(string) $task->getId()];

        foreach ($task->getNextTasks() as $childTask) {
            $ids = array_merge($ids, $this->collectExcludedTaskIds($childTask));
        }

        return $ids;
    }
}
