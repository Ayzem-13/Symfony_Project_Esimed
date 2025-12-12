<?php

namespace App\EventSubscriber;

use App\Entity\Task;
use App\Enum\TaskStatus;
use App\Service\NotificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;

class TaskWorkflowSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private NotificationService $notificationService,
        private EntityManagerInterface $entityManager,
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

        // Check if all tasks in the milestone are completed
        $this->checkMilestoneCompletion($task);
    }

    private function checkMilestoneCompletion(Task $task): void
    {
        $milestone = $task->getMilestone();
        if ($milestone === null) {
            return;
        }

        // If milestone already has an actual delivery date, skip
        if ($milestone->getActualDeliveryDate() !== null) {
            return;
        }

        // Check if all tasks are completed
        $allCompleted = true;
        foreach ($milestone->getTasks() as $milestoneTask) {
            if ($milestoneTask->getStatus() !== TaskStatus::COMPLETED->value) {
                $allCompleted = false;
                break;
            }
        }

        // If all tasks are completed, set the actual delivery date to today
        if ($allCompleted) {
            $milestone->setActualDeliveryDate(new \DateTimeImmutable());
            $this->entityManager->flush();

            // Notify milestone completion
            $this->notificationService->notifyMilestoneCompleted($milestone);
        }
    }
}
