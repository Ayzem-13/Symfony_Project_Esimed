<?php

namespace App\EntityListener;

use App\Entity\Milestone;
use App\Service\NotificationService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

#[AsEntityListener(event: Events::postPersist, entity: Milestone::class)]
#[AsEntityListener(event: Events::preUpdate, entity: Milestone::class)]
#[AsEntityListener(event: Events::postUpdate, entity: Milestone::class)]
final class MilestoneEntityListener
{
    private array $changes = [];

    public function __construct(
        private NotificationService $notificationService,
    ) {
    }

    public function postPersist(Milestone $milestone, LifecycleEventArgs $event): void
    {
        $responsible = $milestone->getResponsible();
        if ($responsible) {
            $this->notificationService->notifyMilestoneAssigned($milestone, $responsible);
        }
    }

    public function preUpdate(Milestone $milestone, PreUpdateEventArgs $event): void
    {
        $id = (string) $milestone->getId();
        $this->changes[$id] = [
            'responsibleChanged' => false,
            'originalResponsible' => null,
            'wasCompleted' => false,
        ];

        if ($event->hasChangedField('responsible')) {
            $this->changes[$id]['responsibleChanged'] = true;
            $this->changes[$id]['originalResponsible'] = $event->getOldValue('responsible');
        }

        if ($event->hasChangedField('actualDeliveryDate')) {
            $oldValue = $event->getOldValue('actualDeliveryDate');
            $newValue = $event->getNewValue('actualDeliveryDate');
            $this->changes[$id]['wasCompleted'] = $oldValue === null && $newValue !== null;
        }
    }

    public function postUpdate(Milestone $milestone, LifecycleEventArgs $event): void
    {
        $id = (string) $milestone->getId();
        if (!isset($this->changes[$id])) {
            return;
        }

        $changes = $this->changes[$id];
        $responsible = $milestone->getResponsible();

        if ($changes['responsibleChanged'] && $responsible) {
            $this->notificationService->notifyMilestoneAssigned($milestone, $responsible);
        }

        if ($changes['wasCompleted']) {
            $this->notificationService->notifyMilestoneCompleted($milestone);
        }

        unset($this->changes[$id]);
    }
}
