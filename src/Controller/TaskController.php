<?php

namespace App\Controller;

use App\Entity\Milestone;
use App\Entity\Task;
use App\Enum\TaskStatus;
use App\Form\TaskType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Workflow\WorkflowInterface;

#[Route('/milestone/{id}/task')]
final class TaskController extends AbstractController
{
    #[Route('', name: 'app_task_index', methods: ['GET'])]
    public function index(Milestone $milestone, WorkflowInterface $taskStatusStateMachine): Response
    {
        $tasks = $milestone->getTasks();

        return $this->render('task/index.html.twig', [
            'milestone' => $milestone,
            'tasks' => $tasks,
            'workflow' => $taskStatusStateMachine,
        ]);
    }

    #[Route('/new', name: 'app_task_new', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function new(Request $request, Milestone $milestone, EntityManagerInterface $entityManager): Response
    {
        $task = new Task();
        $task->setMilestone($milestone);

        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($task);
            $entityManager->flush();

            return $this->redirectToRoute('app_task_index', ['id' => $milestone->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('task/new.html.twig', [
            'milestone' => $milestone,
            'task' => $task,
            'form' => $form,
        ]);
    }

    #[Route('/{task}', name: 'app_task_show', methods: ['GET'])]
    public function show(Milestone $milestone, Task $task, WorkflowInterface $taskStatusStateMachine): Response
    {
        if ($task->getMilestone() !== $milestone) {
            throw $this->createNotFoundException('Task not found in this milestone');
        }

        return $this->render('task/show.html.twig', [
            'milestone' => $milestone,
            'task' => $task,
            'workflow' => $taskStatusStateMachine,
        ]);
    }

    #[Route('/{task}/edit', name: 'app_task_edit', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function edit(Request $request, Milestone $milestone, Task $task, EntityManagerInterface $entityManager): Response
    {
        if ($task->getMilestone() !== $milestone) {
            throw $this->createNotFoundException('Task not found in this milestone');
        }

        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_task_index', ['id' => $milestone->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('task/edit.html.twig', [
            'milestone' => $milestone,
            'task' => $task,
            'form' => $form,
        ]);
    }

    #[Route('/{task}', name: 'app_task_delete', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function delete(Request $request, Milestone $milestone, Task $task, EntityManagerInterface $entityManager): Response
    {
        if ($task->getMilestone() !== $milestone) {
            throw $this->createNotFoundException('Task not found in this milestone');
        }

        if ($this->isCsrfTokenValid('delete'.$task->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($task);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_task_index', ['id' => $milestone->getId()], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{task}/transition/{transition}', name: 'app_task_transition', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function transition(Milestone $milestone, Task $task, string $transition, WorkflowInterface $taskStatusStateMachine, EntityManagerInterface $entityManager): Response
    {
        if ($task->getMilestone() !== $milestone) {
            throw $this->createNotFoundException('Task not found in this milestone');
        }

        if ($taskStatusStateMachine->can($task, $transition)) {
            $taskStatusStateMachine->apply($task, $transition);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_task_index', ['id' => $milestone->getId()], Response::HTTP_SEE_OTHER);
    }
}
