<?php

namespace App\Controller;

use App\Entity\Milestone;
use App\Form\MilestoneType;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/project/{slug}/milestone')]
final class MilestoneController extends AbstractController
{
    #[Route('', name: 'app_milestone_index', methods: ['GET'])]
    public function index(string $slug, ProjectRepository $projectRepository): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project) {
            throw $this->createNotFoundException('Project not found');
        }

        return $this->render('milestone/index.html.twig', [
            'project' => $project,
            'milestones' => $project->getMilestones(),
        ]);
    }

    #[Route('/new', name: 'app_milestone_new', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function new(Request $request, string $slug, ProjectRepository $projectRepository, EntityManagerInterface $entityManager): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project) {
            throw $this->createNotFoundException('Project not found');
        }

        $milestone = new Milestone();
        $milestone->setProject($project);

        $form = $this->createForm(MilestoneType::class, $milestone);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($milestone);
            $entityManager->flush();

            return $this->redirectToRoute('app_milestone_index', ['slug' => $slug], Response::HTTP_SEE_OTHER);
        }

        return $this->render('milestone/new.html.twig', [
            'project' => $project,
            'milestone' => $milestone,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_milestone_show', methods: ['GET'])]
    public function show(string $slug, Milestone $milestone, ProjectRepository $projectRepository): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project || $milestone->getProject() !== $project) {
            throw $this->createNotFoundException('Milestone not found');
        }

        return $this->render('milestone/show.html.twig', [
            'project' => $project,
            'milestone' => $milestone,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_milestone_edit', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function edit(Request $request, string $slug, Milestone $milestone, ProjectRepository $projectRepository, EntityManagerInterface $entityManager): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project || $milestone->getProject() !== $project) {
            throw $this->createNotFoundException('Milestone not found');
        }

        $form = $this->createForm(MilestoneType::class, $milestone);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_milestone_index', ['slug' => $slug], Response::HTTP_SEE_OTHER);
        }

        return $this->render('milestone/edit.html.twig', [
            'project' => $project,
            'milestone' => $milestone,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_milestone_delete', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function delete(Request $request, string $slug, Milestone $milestone, ProjectRepository $projectRepository, EntityManagerInterface $entityManager): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project || $milestone->getProject() !== $project) {
            throw $this->createNotFoundException('Milestone not found');
        }

        if ($this->isCsrfTokenValid('delete'.$milestone->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($milestone);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_milestone_index', ['slug' => $slug], Response::HTTP_SEE_OTHER);
    }
}
