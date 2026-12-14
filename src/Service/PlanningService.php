<?php

namespace App\Service;

use Doctrine\DBAL\Connection;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PlanningService
{
    public function __construct(
        private Connection $connection
    ) {
    }

    // ==========================================
    // 1. MAIN FUNCTION
    // ==========================================

    public function savePlanning(array $data, int $userId): array
    {
        // Validate data and calculate period
        $period = $this->calculatePlanningPeriod($data);

        // Get employee contract
        $contractId = $this->getEmployeeContract(
            $data['employeeId'],
            $data['dossierId']
        );

        // Verify planning code
        $this->validatePlanningCode(
            $data['codeId'],
            $data['type']
        );

        // Save planning
        $result = $this->executePlanningTransaction(
            $data,
            $period,
            $contractId,
            $userId
        );

        return array_merge($result, [
            'year' => $period['year'],
        ]);
    }


    // ==========================================
    // 2. VALIDATE DATA AND CALCULATE PERIOD
    // ==========================================

    private function calculatePlanningPeriod(array $data): array
    {
        if (
            $data['employeeId'] <= 0 ||
            $data['dossierId'] <= 0 ||
            $data['codeId'] <= 0 ||
            !in_array($data['type'], ['J', 'N'], true) ||
            !in_array($data['scope'], ['day', 'month'], true) ||
            !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $data['month'])
        ) {
            throw new BadRequestHttpException('Invalid planning data.');
        }

        [$year, $monthNumber] = array_map(
            'intval',
            explode('-', $data['month'])
        );

        $monthStart = new \DateTimeImmutable(
            sprintf('%04d-%02d-01', $year, $monthNumber)
        );

        $monthEnd = $monthStart->modify('last day of this month');

        $today = new \DateTimeImmutable('today');

        if ($data['scope'] === 'day') {

            if (!checkdate($monthNumber, $data['day'], $year)) {
                throw new BadRequestHttpException('Invalid planning date.');
            }

            $startDate = new \DateTimeImmutable(
                sprintf('%04d-%02d-%02d', $year, $monthNumber, $data['day'])
            );

            $endDate = $startDate;

        } else {

            $startDate = $monthStart < $today
                ? $today
                : $monthStart;

            $endDate = $monthEnd;
        }

        if ($startDate < $today || $startDate > $endDate) {
            throw new AccessDeniedHttpException(
                'Previous dates cannot be modified.'
            );
        }

        return [
            'year' => $year,
            'monthNumber' => $monthNumber,
            'monthStart' => $monthStart,
            'monthEnd' => $monthEnd,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
    }


    // ==========================================
    // 3. GET EMPLOYEE CONTRACT
    // ==========================================

    private function getEmployeeContract(
        int $employeeId,
        int $dossierId
    ): int {

        $contracts = $this->connection->fetchAllAssociative(
            'SELECT id
             FROM lcontract
             WHERE employe_id = :employee
             AND dossier_id = :dossier',
            [
                'employee' => $employeeId,
                'dossier' => $dossierId,
            ]
        );

        if (count($contracts) === 0) {
            throw new NotFoundHttpException(
                'No contract found for this employee.'
            );
        }

        if (count($contracts) > 1) {
            throw new ConflictHttpException(
                'Multiple contracts found. Contract selection is required.'
            );
        }

        return (int) $contracts[0]['id'];
    }


    // ==========================================
    // 4. VALIDATE PLANNING CODE
    // ==========================================

    private function validatePlanningCode(
        int $codeId,
        string $type
    ): void {

        $planningCode = $this->connection->fetchAssociative(
            'SELECT id, code, type
             FROM p_planning_cab
             WHERE id = :id',
            ['id' => $codeId]
        );

        if (!$planningCode) {
            throw new NotFoundHttpException(
                'Planning code not found.'
            );
        }

        if ($planningCode['type'] !== $type) {
            throw new AccessDeniedHttpException(
                'Planning type does not match the selected code.'
            );
        }
    }


    // ==========================================
    // 5. TRANSACTION MANAGEMENT
    // ==========================================

    private function executePlanningTransaction(
        array $data,
        array $period,
        int $contractId,
        int $userId
    ): array {

        $this->connection->beginTransaction();

        try {

            // Find or create planning
            $planningId = $this->findOrCreatePlanning(
                $data,
                $period,
                $contractId,
                $userId
            );

            // Process all days
            $result = $this->processPlanningDays(
                $data,
                $period,
                $contractId,
                $planningId
            );

            if ($result['savedDays'] === 0) {
                throw new \RuntimeException(
                    'No planning was saved. Check the weekday configuration.'
                );
            }

            $this->connection->commit();

            return $result;

        } catch (\Throwable $exception) {

            if ($this->connection->isTransactionActive()) {
                $this->connection->rollBack();
            }

            throw $exception;
        }
    }


    // ==========================================
    // 6. FIND OR CREATE T_PLANNING
    // ==========================================

    private function findOrCreatePlanning(
        array $data,
        array $period,
        int $contractId,
        int $userId
    ): int {

        if ($data['scope'] === 'month') {

            $planning = $this->connection->fetchAssociative(
                'SELECT id, date_debut, date_fin
                 FROM t_planning
                 WHERE lcontract_id = :contract
                 AND date_debut <= :endDate
                 AND date_fin >= :startDate
                 ORDER BY id DESC
                 LIMIT 1',
                [
                    'contract' => $contractId,
                    'startDate' => $period['startDate']->format('Y-m-d'),
                    'endDate' => $period['endDate']->format('Y-m-d'),
                ]
            );

        } else {

            $planning = $this->connection->fetchAssociative(
                'SELECT id, date_debut, date_fin
                 FROM t_planning
                 WHERE lcontract_id = :contract
                 AND date_debut <= :startDate
                 AND date_fin >= :endDate
                 ORDER BY id DESC
                 LIMIT 1',
                [
                    'contract' => $contractId,
                    'startDate' => $period['startDate']->format('Y-m-d'),
                    'endDate' => $period['endDate']->format('Y-m-d'),
                ]
            );
        }

        // Existing planning
        if ($planning) {
            return (int) $planning['id'];
        }

        // Create new planning
        $this->connection->insert('t_planning', [
            'lcontract_id' => $contractId,
            'date_debut' => $period['startDate']->format('Y-m-d'),
            'date_fin' => $period['endDate']->format('Y-m-d'),
            'date_creation' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
            'cree_par' => $userId,
            'planning_cab_id' => $data['codeId'],
        ]);

        return (int) $this->connection->lastInsertId();
    }


    // ==========================================
    // 7. PROCESS PLANNING DAYS
    // ==========================================

    private function processPlanningDays(
        array $data,
        array $period,
        int $contractId,
        int $planningId
    ): array {

        $savedDays = 0;
        $skippedDays = 0;

        for (
            $date = $period['startDate'];
            $date <= $period['endDate'];
            $date = $date->modify('+1 day')
        ) {

            $saved = $this->savePlanningDay(
                $date,
                $data,
                $contractId,
                $planningId
            );

            if ($saved) {
                $savedDays++;
            } else {
                $skippedDays++;
            }
        }

        return [
            'savedDays' => $savedDays,
            'skippedDays' => $skippedDays,
        ];
    }


    // ==========================================
    // 8. SAVE ONE PLANNING DAY
    // ==========================================

    private function savePlanningDay(
        \DateTimeImmutable $date,
        array $data,
        int $contractId,
        int $planningId
    ): bool {

        $weekdays = [
            1 => 'lundi',
            2 => 'mardi',
            3 => 'mercredi',
            4 => 'jeudi',
            5 => 'vendredi',
            6 => 'samedi',
            7 => 'dimanche',
        ];

        $weekdayColumn = $weekdays[(int) $date->format('N')];

        // Get daily template
        $template = $this->connection->fetchAssociative(
            "SELECT *
             FROM p_planning_det
             WHERE planning_cab_id = :codeId
             AND `$weekdayColumn` = 1
             ORDER BY id ASC
             LIMIT 1",
            ['codeId' => $data['codeId']]
        );

        if (!$template) {

            if ($data['scope'] === 'day') {
                throw new \RuntimeException(
                    'The selected planning code does not apply to this weekday.'
                );
            }

            return false;
        }

        // Prepare daily data
        $detailData = $this->preparePlanningDetailData(
            $template,
            $date
        );

        // Find existing detail
        $existingDetail = $this->findExistingPlanningDetail(
            $contractId,
            $date
        );

        // Insert or update
        $this->insertOrUpdatePlanningDetail(
            $detailData,
            $existingDetail,
            $date,
            $planningId
        );

        return true;
    }


    // ==========================================
    // 9. PREPARE WORKING HOURS
    // ==========================================

    private function preparePlanningDetailData(
        array $template,
        \DateTimeImmutable $date
    ): array {

        $dateString = $date->format('Y-m-d');

        $hours = [];

        for ($i = 1; $i <= 4; $i++) {

            $templateTime = $template['p' . $i] ?? null;

            $hours['p' . $i . '_prevu'] = $templateTime
                ? $dateString . ' ' . $templateTime
                : null;
        }

        return array_merge($hours, [
            'nature_journee' => $template['nature_journee'],
            'p_planning_det_id' => $template['id'],
        ]);
    }


    // ==========================================
    // 10. FIND EXISTING DAILY DETAIL
    // ==========================================

    private function findExistingPlanningDetail(
        int $contractId,
        \DateTimeImmutable $date
    ): array|false {

        return $this->connection->fetchAssociative(
            'SELECT d.id
             FROM t_planning_det d
             INNER JOIN t_planning p
                ON p.id = d.t_planning_id
             WHERE p.lcontract_id = :contract
             AND d.jour = :day
             AND d.mois = :month
             AND d.annee = :year
             ORDER BY d.id DESC
             LIMIT 1',
            [
                'contract' => $contractId,
                'day' => (int) $date->format('j'),
                'month' => (int) $date->format('n'),
                'year' => (int) $date->format('Y'),
            ]
        );
    }


    // ==========================================
    // 11. INSERT OR UPDATE DAILY DETAIL
    // ==========================================

    private function insertOrUpdatePlanningDetail(
        array $detailData,
        array|false $existingDetail,
        \DateTimeImmutable $date,
        int $planningId
    ): void {

        if ($existingDetail) {

            // Update existing day
            // Preserve absence and motif
            $this->connection->update(
                't_planning_det',
                $detailData,
                ['id' => $existingDetail['id']]
            );

        } else {

            // Insert new day
            $this->connection->insert(
                't_planning_det',
                array_merge($detailData, [
                    'jour' => (int) $date->format('j'),
                    'mois' => (int) $date->format('n'),
                    'annee' => (int) $date->format('Y'),
                    'absence' => 0,
                    't_planning_id' => $planningId,
                ])
            );
        }
    }
}
