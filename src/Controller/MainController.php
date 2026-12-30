<?php

namespace App\Controller;

use App\Repository\CoeurRepository;
use App\Repository\ProfilRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    /*Cette route est appelée à l'ouverture du projet*/
    #[Route('/', name: 'home', methods: ['GET'])]
    public function index(ProfilRepository $repo, CoeurRepository $coeurRepository): Response
    {
        $profils = $repo->findBy([], ['id' => 'DESC'], 8);
        $coeursEnvoyes = [];
        $profilUtilisateur = $this->getUser()?->getProfil();

        if ($profilUtilisateur !== null) {
            $coeursEnvoyes = $coeurRepository->getDestinatairesLikes($profilUtilisateur->getId());
        }

        return $this->render('index.html.twig', [
            'profils' => $profils,
            'coeursEnvoyes' => $coeursEnvoyes,
        ]);
    }
}