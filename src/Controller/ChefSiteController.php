<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ChefSiteController extends AbstractController
{
    #[Route('/chef_site_dashboard', name: 'chef_site_dashboard')]
    public function index(): Response
    {
        return $this->render('chef_site/index.html.twig', [
            'user' => $this->getUser(),
        ]);
    }
}
