<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\ProjectRepository;
use App\Service\MilestoneCalculatorService;
use App\Service\ProjectCalculatorService;
use App\Service\RequirementCoverageService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class DashboardController extends AbstractController
{
    public function __construct(
        private readonly ProjectCalculatorService $projectCalculator,
        private readonly RequirementCoverageService $coverageService,
        private readonly MilestoneCalculatorService $milestoneCalculator,
    ) {
    }

    #[Route('/dashboard', name: 'app_dashboard')]
    #[IsGranted('IS_AUTHENTICATED')]
    public function index(ProjectRepository $projectRepository): Response
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('Invalid user type.');
        }

        $projects = $projectRepository->findProjectsForUser($user);

        $projectsData = [];
        $calendarEvents = [];

        foreach ($projects as $project) {
            $projectsData[] = [
                'project' => $project,
                'progress' => $this->projectCalculator->getProgress($project),
                'coverage' => $this->coverageService->getCoverageRate($project),
                'theoreticalEndDate' => $this->projectCalculator->getTheoreticalEndDate($project),
            ];

            // Collect calendar events for milestones
            foreach ($project->getMilestones() as $milestone) {
                // Planned delivery date
                if ($milestone->getPlannedDeliveryDate()) {
                    $calendarEvents[] = [
                        'date' => $milestone->getPlannedDeliveryDate(),
                        'type' => 'planned',
                        'label' => $milestone->getLabel(),
                        'project' => $project->getName(),
                        'projectSlug' => $project->getSlug(),
                        'milestoneId' => $milestone->getId(),
                    ];
                }

                // Actual delivery date
                if ($milestone->getActualDeliveryDate()) {
                    $calendarEvents[] = [
                        'date' => $milestone->getActualDeliveryDate(),
                        'type' => 'actual',
                        'label' => $milestone->getLabel(),
                        'project' => $project->getName(),
                        'projectSlug' => $project->getSlug(),
                        'milestoneId' => $milestone->getId(),
                    ];
                }

                // Theoretical end date
                $theoreticalDate = $this->milestoneCalculator->getTheoreticalEndDate($milestone);
                if ($theoreticalDate) {
                    $calendarEvents[] = [
                        'date' => $theoreticalDate,
                        'type' => 'theoretical',
                        'label' => $milestone->getLabel(),
                        'project' => $project->getName(),
                        'projectSlug' => $project->getSlug(),
                        'milestoneId' => $milestone->getId(),
                    ];
                }
            }
        }

        // Sort events by date
        usort($calendarEvents, fn($a, $b) => $a['date'] <=> $b['date']);

        return $this->render('dashboard/index.html.twig', [
            'projectsData' => $projectsData,
            'calendarEvents' => $calendarEvents,
        ]);
    }
}
