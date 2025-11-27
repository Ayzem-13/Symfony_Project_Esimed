<?php

namespace App\Controller;

use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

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
}
