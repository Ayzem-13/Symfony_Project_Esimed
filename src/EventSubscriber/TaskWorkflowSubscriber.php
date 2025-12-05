<?php

namespace App\EventSubscriber;

use App\Entity\Task;
use App\Service\NotificationService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;

class TaskWorkflowSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private NotificationService $notificationService,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            'workflow.task_status.completed.complete' => 'onTaskCompleted',
        ];
    }

    public function onTaskCompleted(CompletedEvent $event): void
    {
        $task = $event->getSubject();

        if (!$task instanceof Task) {
            return;
        }

        $this->notificationService->notifyTaskCompleted($task);
    }
}
