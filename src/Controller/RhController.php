<?php

namespace App\Controller;

use App\Repository\PdossierRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RhController extends AbstractController
{
    #[Route('/rh_dashboard', name: 'rh_dashboard')]
    #[IsGranted('ROLE_RH')]
    public function index(
        PdossierRepository $pdossierRepository
    ): Response {
        $dossiers = $pdossierRepository->createQueryBuilder('d')
            ->select('DISTINCT d')
            ->getQuery()
            ->getResult();
        return $this->render('rh/index.html.twig', [
            'dossiers' => $dossiers,
        ]);
    }
}
