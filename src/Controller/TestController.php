<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TestController extends AbstractController
{
    #[Route('/test', name: 'test')]
    public function Calendar(Request $request): Response
    {
        $currentDate = new \DateTimeImmutable();
        $currentMonth = (int) $currentDate->format("n");
        $currentYear = (int) $currentDate->format("Y");

        $monthNumber = (int) $request->query->get("month", $currentMonth);
        $year = (int) $request->query->get("year", $currentYear);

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

        $daysOfWeek = [
            'Lundi',
            'Mardi',
            'Mercredi',
            'Jeudi',
            'Vendredi',
            'Samedi',
            'Dimanche',
        ];

        $date = new \DateTimeImmutable("$year-$monthNumber-01");
        $daysInMonth = (int) $date->format("t");
        $firstDay = (int) $date->format("N");

        return $this->render('test.html.twig', [
            'months' => $months,
            'daysOfWeek' => $daysOfWeek,

            'currentMonth' => $currentMonth,
            'currentYear' => $currentYear,
            'monthNumber' => $monthNumber,
            'year' => $year,

            'daysInMonth' => $daysInMonth,
            'firstDay' => $firstDay

        ]);
    }
}
