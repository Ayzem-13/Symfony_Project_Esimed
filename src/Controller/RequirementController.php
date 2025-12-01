<?php

namespace App\Controller;

use App\Entity\Requirement;
use App\Form\RequirementType;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/project/{slug}/requirement')]
final class RequirementController extends AbstractController
{
    #[Route('', name: 'app_requirement_index', methods: ['GET'])]
    public function index(string $slug, ProjectRepository $projectRepository): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project) {
            throw $this->createNotFoundException('Project not found');
        }

        return $this->render('requirement/index.html.twig', [
            'project' => $project,
            'requirements' => $project->getRequirements(),
        ]);
    }

    #[Route('/new', name: 'app_requirement_new', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function new(Request $request, string $slug, ProjectRepository $projectRepository, EntityManagerInterface $entityManager): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project) {
            throw $this->createNotFoundException('Project not found');
        }

        $requirement = new Requirement();
        $requirement->setProject($project);

        $form = $this->createForm(RequirementType::class, $requirement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $requirement->setCreatedAt(new \DateTimeImmutable());
            $requirement->setUpdatedAt(new \DateTimeImmutable());

            $entityManager->persist($requirement);
            $entityManager->flush();

            return $this->redirectToRoute('app_requirement_index', ['slug' => $slug], Response::HTTP_SEE_OTHER);
        }

        return $this->render('requirement/new.html.twig', [
            'project' => $project,
            'requirement' => $requirement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_requirement_show', methods: ['GET'])]
    public function show(string $slug, Requirement $requirement, ProjectRepository $projectRepository): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project || $requirement->getProject() !== $project) {
            throw $this->createNotFoundException('Requirement not found');
        }

        return $this->render('requirement/show.html.twig', [
            'project' => $project,
            'requirement' => $requirement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_requirement_edit', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function edit(Request $request, string $slug, Requirement $requirement, ProjectRepository $projectRepository, EntityManagerInterface $entityManager): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project || $requirement->getProject() !== $project) {
            throw $this->createNotFoundException('Requirement not found');
        }

        $form = $this->createForm(RequirementType::class, $requirement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $requirement->setUpdatedAt(new \DateTimeImmutable());

            $entityManager->flush();

            return $this->redirectToRoute('app_requirement_index', ['slug' => $slug], Response::HTTP_SEE_OTHER);
        }

        return $this->render('requirement/edit.html.twig', [
            'project' => $project,
            'requirement' => $requirement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_requirement_delete', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function delete(Request $request, string $slug, Requirement $requirement, ProjectRepository $projectRepository, EntityManagerInterface $entityManager): Response
    {
        $project = $projectRepository->findOneBy(['slug' => $slug]);

        if (!$project || $requirement->getProject() !== $project) {
            throw $this->createNotFoundException('Requirement not found');
        }

        if ($this->isCsrfTokenValid('delete'.$requirement->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($requirement);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_requirement_index', ['slug' => $slug], Response::HTTP_SEE_OTHER);
    }
}
