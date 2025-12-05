<?php

namespace App\EntityListener;

use App\Entity\Project;
use App\Service\NotificationService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Symfony\Component\String\Slugger\SluggerInterface;

#[AsEntityListener(event: Events::prePersist, entity: Project::class)]
#[AsEntityListener(event: Events::postPersist, entity: Project::class)]
#[AsEntityListener(event: Events::preUpdate, entity: Project::class)]
#[AsEntityListener(event: Events::postUpdate, entity: Project::class)]
final class ProjectEntityListener
{
    private array $changes = [];

    public function __construct(
        private SluggerInterface $slugger,
        private NotificationService $notificationService,
    ) {
    }

    public function prePersist(Project $project, LifecycleEventArgs $event): void
    {
        $project->computeSlug($this->slugger);
    }

    public function postPersist(Project $project, LifecycleEventArgs $event): void
    {
        $responsible = $project->getResponsible();
        if ($responsible) {
            $this->notificationService->notifyProjectAssigned($project, $responsible);
        }
    }

    public function preUpdate(Project $project, PreUpdateEventArgs $event): void
    {
        $project->computeSlug($this->slugger);

        $id = (string) $project->getId();
        $this->changes[$id] = ['responsibleChanged' => false];

        if ($event->hasChangedField('responsible')) {
            $this->changes[$id]['responsibleChanged'] = true;
        }
    }

    public function postUpdate(Project $project, LifecycleEventArgs $event): void
    {
        $id = (string) $project->getId();
        if (!isset($this->changes[$id])) {
            return;
        }

        $responsible = $project->getResponsible();

        if ($this->changes[$id]['responsibleChanged'] && $responsible) {
            $this->notificationService->notifyProjectAssigned($project, $responsible);
        }

        unset($this->changes[$id]);
    }
}
