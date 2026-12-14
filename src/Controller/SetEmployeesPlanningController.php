<?php

namespace App\Controller;

use App\Service\PlanningService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class SetEmployeesPlanningController extends AbstractController
{
    #[Route('/planning/save', name: 'planning_save', methods: ['POST'])]
    #[IsGranted('ROLE_RH')]
    
    public function savePlanning(
        Request $request,
        PlanningService $planningService
    ): Response {

        // 1. Get form data
        $data = [
            'employeeId' => $request->request->getInt('employee_id'),
            'dossierId' => $request->request->getInt('dossier_id'),
            'day' => $request->request->getInt('day'),
            'month' => (string) $request->request->get('month'),
            'codeId' => $request->request->getInt('code_id'),
            'type' => $request->request->get('type'),
            'scope' => $request->request->get('application'),
        ];

        // 2. Validate CSRF
        if (!$this->isCsrfTokenValid(
            'save_planning',
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException(
                'Invalid CSRF token.'
            );
        }

        // 3. Get authenticated user
        $user = $this->getUser();

        if (!$user || !method_exists($user, 'getId')) {
            throw $this->createAccessDeniedException();
        }

        // 4. Call Service
        $result = $planningService->savePlanning(
            $data,
            (int) $user->getId()
        );

        // 5. Success message
        $this->addFlash(
            'success',
            sprintf(
                'Planning enregistré avec succès. %d jour(s) enregistré(s).',
                $result['savedDays']
            )
        );

        // 6. Redirect
        return $this->redirectToRoute(
            'app_get_employees_planning',
            [
                'id' => $data['dossierId'],
                'employee' => $data['employeeId'],
                'month' => $data['month'],
                'year' => $result['year'],
            ]
        );
    }
}
