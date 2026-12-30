<?php

namespace App\Controller;

use App\Repository\CoeurRepository;
use App\Repository\ProfilRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StatistiqueController extends AbstractController
{
    #[Route('/statistiques', name: 'stats_index', methods: ['GET'])]
    public function index(ProfilRepository $profilRepo, CoeurRepository $coeurRepo): Response
    {
        return $this->render('profils/statistiques.html.twig', [
            'profils_actifs' => $profilRepo->count(['actif' => true]),
            'total_coeurs' => $coeurRepo->count([]),
            'profils_par_ville' => $profilRepo->compterParVille(),
            'les_plus_aimes' => $coeurRepo->lesPlusAimes(),
        ]);
    }
}
