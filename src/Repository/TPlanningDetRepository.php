<?php

namespace App\Repository;

use App\Entity\TPlanningDet;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TPlanningDetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TPlanningDet::class);
    }

    public function findEmployeeMonthPlanning(
        int $employeeId,
        int $dossierId,
        int $year,
        int $month
    ): array {
        return $this->createQueryBuilder('td')
            ->join('td.tPlanningId', 'tp')
            ->join('tp.lcontract', 'lc')
            ->leftJoin('td.pPlanningDetId', 'pd')
            ->leftJoin('pd.planningCabId', 'pc')
            ->addSelect('pd', 'pc')
            ->where('lc.employeId = :employee')
            ->andWhere('lc.dossierId = :dossier')
            ->andWhere('td.annee = :year')
            ->andWhere('td.mois = :month')
            ->setParameter('employee', $employeeId)
            ->setParameter('dossier', $dossierId)
            ->setParameter('year', $year)
            ->setParameter('month', $month)
            ->orderBy('td.jour', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
