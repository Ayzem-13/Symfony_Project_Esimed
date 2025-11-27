<?php

namespace App\Controller;

use App\Entity\Project;
use App\Repository\RequirementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/project/{id}/requirement')]
final class RequirementController extends AbstractController
{
    #[Route('', name: 'app_requirement_index', methods: ['GET'])]
    public function index (Project $project, RequirementRepository $requirementRepository): Response
    {
        $requirements = $project->getRequirements();

        return $this->render('requirement/index.html.twig', [
            'project' => $project,
            'requirements' => $requirements,
        ]);
    }
}
