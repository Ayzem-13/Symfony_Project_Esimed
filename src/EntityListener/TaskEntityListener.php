<?php

namespace App\EntityListener;

use App\Entity\Task;
use App\Service\NotificationService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

#[AsEntityListener(event: Events::postPersist, entity: Task::class)]
#[AsEntityListener(event: Events::preUpdate, entity: Task::class)]
#[AsEntityListener(event: Events::postUpdate, entity: Task::class)]
final class TaskEntityListener
{
    private array $changes = [];

    public function __construct(
        private NotificationService $notificationService,
    ) {
    }

    public function postPersist(Task $task, LifecycleEventArgs $event): void
    {
        $responsible = $task->getResponsible();
        if ($responsible) {
            $this->notificationService->notifyTaskAssigned($task, $responsible);
        }
    }

    public function preUpdate(Task $task, PreUpdateEventArgs $event): void
    {
        $id = (string) $task->getId();
        $this->changes[$id] = ['responsibleChanged' => false];

        if ($event->hasChangedField('responsible')) {
            $this->changes[$id]['responsibleChanged'] = true;
        }
    }

    public function postUpdate(Task $task, LifecycleEventArgs $event): void
    {
        $id = (string) $task->getId();
        if (!isset($this->changes[$id])) {
            return;
        }

        $responsible = $task->getResponsible();

        if ($this->changes[$id]['responsibleChanged'] && $responsible) {
            $this->notificationService->notifyTaskAssigned($task, $responsible);
        }

        unset($this->changes[$id]);
    }
}
