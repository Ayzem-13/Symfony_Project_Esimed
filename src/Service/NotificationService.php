<?php

namespace App\Service;

use App\Entity\Milestone;
use App\Entity\Project;
use App\Entity\Task;
use App\Entity\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class NotificationService
{
    public function __construct(
        private MailerInterface $mailer,
    ) {
    }

    public function notifyProjectAssigned(Project $project, User $responsible): void
    {
        $email = (new TemplatedEmail())
            ->to($responsible->getEmail())
            ->subject('You have been assigned to a project: ' . $project->getName())
            ->htmlTemplate('emails/project_assigned.html.twig')
            ->context([
                'project' => $project,
                'responsible' => $responsible,
            ]);

        $this->mailer->send($email);
    }

    public function notifyMilestoneAssigned(Milestone $milestone, User $responsible): void
    {
        $email = (new TemplatedEmail())
            ->to($responsible->getEmail())
            ->subject('You have been assigned to a milestone: ' . $milestone->getLabel())
            ->htmlTemplate('emails/milestone_assigned.html.twig')
            ->context([
                'milestone' => $milestone,
                'responsible' => $responsible,
            ]);

        $this->mailer->send($email);
    }

    public function notifyMilestoneCompleted(Milestone $milestone): void
    {
        $responsible = $milestone->getResponsible();
        if (!$responsible) {
            return;
        }

        $email = (new TemplatedEmail())
            ->to($responsible->getEmail())
            ->subject('Milestone completed: ' . $milestone->getLabel())
            ->htmlTemplate('emails/milestone_completed.html.twig')
            ->context([
                'milestone' => $milestone,
                'responsible' => $responsible,
            ]);

        $this->mailer->send($email);
    }

    public function notifyTaskAssigned(Task $task, User $responsible): void
    {
        $email = (new TemplatedEmail())
            ->to($responsible->getEmail())
            ->subject('You have been assigned to a task: ' . $task->getLabel())
            ->htmlTemplate('emails/task_assigned.html.twig')
            ->context([
                'task' => $task,
                'responsible' => $responsible,
            ]);

        $this->mailer->send($email);
    }

    public function notifyTaskCompleted(Task $task): void
    {
        $responsible = $task->getResponsible();
        if (!$responsible) {
            return;
        }

        $email = (new TemplatedEmail())
            ->to($responsible->getEmail())
            ->subject('Task completed: ' . $task->getLabel())
            ->htmlTemplate('emails/task_completed.html.twig')
            ->context([
                'task' => $task,
                'responsible' => $responsible,
            ]);

        $this->mailer->send($email);
    }
}
