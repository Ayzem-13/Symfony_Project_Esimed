<?php

namespace App\Service;

use App\Entity\Project;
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
}
