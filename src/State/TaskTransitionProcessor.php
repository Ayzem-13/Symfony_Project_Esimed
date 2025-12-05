<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Task;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Workflow\WorkflowInterface;

class TaskTransitionProcessor implements ProcessorInterface
{
    public function __construct(
        private WorkflowInterface $taskStatusStateMachine,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Task
    {
        if (!$data instanceof Task) {
            throw new BadRequestHttpException('Invalid data');
        }

        if (!$operation instanceof Post) {
            throw new BadRequestHttpException('Invalid operation');
        }

        $defaults = $operation->getDefaults() ?? [];
        $transition = $defaults['transition'] ?? null;

        if ($transition === null) {
            throw new BadRequestHttpException('Transition not specified');
        }

        if (!$this->taskStatusStateMachine->can($data, $transition)) {
            throw new BadRequestHttpException(sprintf('Cannot apply transition "%s" on this task', $transition));
        }

        $this->taskStatusStateMachine->apply($data, $transition);
        $this->entityManager->flush();

        return $data;
    }
}
