<?php

namespace App\Controller;

use App\Repository\ProfilRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    public function index(ProfilRepository $repo): Response
    {
        $profils = $repo->findAll();

        return $this->render('index.html.twig', [
            'profils' => $profils,
        ]);
    }
}