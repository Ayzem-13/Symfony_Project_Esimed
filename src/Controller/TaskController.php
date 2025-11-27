<?php

namespace App\Controller;

use App\Entity\Milestone;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/milestone/{id}/task')]
final class TaskController extends AbstractController
{
    #[Route('', name: 'app_task_index', methods: ['GET'])]
    public function index(Milestone $milestone): Response
    {
        $tasks = $milestone->getTasks();

        return $this->render('task/index.html.twig', [
            'milestone' => $milestone,
            'tasks' => $tasks,
        ]);
    }
}
