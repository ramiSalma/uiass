<?php

namespace App\Controller;

use App\Repository\PdossierRepository;
use App\Repository\PemployeRepository;
use App\Repository\PPlanningCabRepository;
use App\Repository\TPlanningDetRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class GetEmployeesPlanningController extends AbstractController
{


    private function getCalendarData(Request $request): array
    {
        $today = new \DateTimeImmutable();

        $currentMonth = (int) $today->format('n');
        $currentYear = (int) $today->format('Y');

        $monthNumber = (int) $request->query->get('month', $currentMonth);
        $year = (int) $request->query->get('year', $currentYear);

        // Validate selected date
        if (
            $monthNumber < 1 ||
            $monthNumber > 12 ||
            $year < $currentYear - 5 ||
            $year > $currentYear
        ) {
            throw $this->createNotFoundException('Invalid date');
        }

        $date = new \DateTimeImmutable(
            sprintf('%04d-%02d-01', $year, $monthNumber)
        );

        $months = [
            1 => 'Janvier',
            2 => 'Février',
            3 => 'Mars',
            4 => 'Avril',
            5 => 'Mai',
            6 => 'Juin',
            7 => 'Juillet',
            8 => 'Août',
            9 => 'Septembre',
            10 => 'Octobre',
            11 => 'Novembre',
            12 => 'Décembre',
        ];

        return [
            'currentMonth' => $currentMonth,
            'currentYear' => $currentYear,

            'monthNumber' => $monthNumber,
            'year' => $year,
            'monthName' => $months[$monthNumber],

            'months' => $months,

            'daysOfWeek' => [
                'Lundi',
                'Mardi',
                'Mercredi',
                'Jeudi',
                'Vendredi',
                'Samedi',
                'Dimanche',
            ],

            'daysInMonth' => (int) $date->format('t'),
            'firstDay' => (int) $date->format('N'),
        ];
    }


    #[Route('/get/employees/planning/{id}', name: 'app_get_employees_planning')]
    #[IsGranted('ROLE_RH')]
    public function getEmployeesPlaning(
        int $id,
        Request $request,
        PdossierRepository $dossierRepository,
        PemployeRepository $employeRepository,
        PPlanningCabRepository $pplanningCab,
        TPlanningDetRepository $planningRepository
    ): Response {

        $dossier = $dossierRepository->find($id);

        if (!$dossier) {
            throw $this->createNotFoundException('Dossier not found');
        }

        $calendar = $this->getCalendarData($request);

        $selectedEmployee = null;
        $employeePlanning = [];

        $employeeId = $request->query->get('employee');

        if ($employeeId) {

            $selectedEmployee = $employeRepository->find($employeeId);

            if (!$selectedEmployee) {
                throw $this->createNotFoundException('Employee not found');
            }

            // Verify employee belongs to dossier
            $belongsToDossier = false;

            foreach ($dossier->getContracts() as $contract) {
                if ($contract->getEmployeId()?->getId() === $selectedEmployee->getId()) {
                    $belongsToDossier = true;
                    break;
                }
            }

            if (!$belongsToDossier) {
                throw $this->createAccessDeniedException();
            }

            // Get monthly planning
            $planningDetails = $planningRepository->findEmployeeMonthPlanning(
                $selectedEmployee->getId(),
                $dossier->getId(),
                $calendar['year'],
                $calendar['monthNumber']
            );

            foreach ($planningDetails as $planning) {
                $employeePlanning[$planning->getJour()][] = $planning;
            }
        }

        // Planning types
        $typeRows = $pplanningCab->createQueryBuilder('p')
            ->select('DISTINCT p.type AS type')
            ->orderBy('p.type', 'ASC')
            ->getQuery()
            ->getScalarResult();

        $planningTypes = array_column($typeRows, 'type');

        // Planning codes
        $planningCodes = $pplanningCab->findBy([], ['code' => 'ASC']);

        return $this->render('get_employees_planning/employees.html.twig', array_merge($calendar, [
            'dossier' => $dossier,
            'selectedEmployee' => $selectedEmployee,
            'employeePlanning' => $employeePlanning,
            'planningTypes' => $planningTypes,
            'planningCodes' => $planningCodes,
        ]));
    }
}
