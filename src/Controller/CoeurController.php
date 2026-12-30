<?php

namespace App\Controller;

use App\Entity\Coeur;
use App\Entity\Profil;
use App\Repository\BlocageRepository;
use App\Repository\CoeurRepository;
use App\Repository\ProfilRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CoeurController extends AbstractController
{
    #[Route('/profils/{id<\d+>}/coeur', name: 'coeur_envoyer', methods: ['POST'])]
    public function envoyer(
        Request $request,
        int $id,
        ProfilRepository $profilRepository,
        CoeurRepository $coeurRepository,
        BlocageRepository $blocageRepository,
        EntityManagerInterface $entityManager
    ): Response
    {
        if (!$this->getUser()) {
            throw $this->createAccessDeniedException('Vous devez être connecté pour envoyer un coeur.');
        }

        if (!$this->isCsrfTokenValid(
            'coeur_envoyer_' . $id,
            (string) $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        $profilDestinataire = $profilRepository->find($id);
        if (!$profilDestinataire) {
            throw $this->createNotFoundException('Profil destinataire introuvable.');
        }

        $profilEmetteur = $this->getUser()->getProfil();
        if ($profilEmetteur === null) {
            throw $this->createAccessDeniedException('Complétez votre profil avant d’envoyer un coeur.');
        }

        if ($profilDestinataire === $profilEmetteur) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas envoyer un coeur à votre propre profil.');
        }

        if ($blocageRepository->existe($profilDestinataire, $profilEmetteur)) {
            throw $this->createAccessDeniedException('Ce profil vous a bloqué.');
        }

        $coeurExistant = $coeurRepository->findOneBy([
            'emetteur' => $profilEmetteur,
            'destinataire' => $profilDestinataire,
        ]);

        if ($coeurExistant) {
            $entityManager->remove($coeurExistant);
            $entityManager->flush();
            $this->addFlash('success', 'Le cœur envoyé à ' . $profilDestinataire->getPseudo() . ' a été supprimé.');

            return $this->redirectToRoute('profil', ['id' => $profilDestinataire->getId()]);
        }

        $coeur = new Coeur();
        $coeur->setEmetteur($profilEmetteur);
        $coeur->setDestinataire($profilDestinataire);

        $entityManager->persist($coeur);
        $entityManager->flush();
        $this->addFlash('success', 'Vous avez envoyé un cœur à ' . $profilDestinataire->getPseudo() . ' !');

        $coeurInverse = $coeurRepository->findOneBy([
            'emetteur' => $profilDestinataire,
            'destinataire' => $profilEmetteur,
        ]);
        if ($coeurInverse) {
            $this->addFlash('success', 'Félicitations ! Vous avez un match avec ' . $profilDestinataire->getPseudo() . ' !');
        }

        return $this->redirectToRoute('explorer');
    }

    #[Route('/profils/coeurs/{id<\d+>}/retirer', name: 'coeur_retirer', methods: ['POST'])]
    public function retirer(
        Request $request,
        int $id,
        CoeurRepository $coeurRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $user = $this->getUser();
        if (!$user) {
            throw $this->createAccessDeniedException('Vous devez être connecté.');
        }

        if (!$this->isCsrfTokenValid('coeur_retirer_' . $id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $coeur = $coeurRepository->find($id);
        if (!$coeur) {
            throw $this->createNotFoundException('Cœur introuvable.');
        }

        $profil = $user->getProfil();
        if ($profil === null || $coeur->getEmetteur() !== $profil) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas retirer ce cœur.');
        }

        $entityManager->remove($coeur);
        $entityManager->flush();
        $this->addFlash('success', 'Le cœur a été retiré.');

        return $this->redirectToRoute('coeur_mes_coeurs');
    }

    #[Route('/mes_Coeurs', name: 'coeur_mes_coeurs', methods: ['GET'])]
    public function mesCoeurs(CoeurRepository $coeurRepository): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        $profil = $this->getUser()->getProfil();
        // Un ancien compte peut utiliser la sélection, tandis qu'un compte récent
        // est redirigé vers la complétion de son profil automatiquement créé.
        if ($profil === null) {
            return $this->redirectToRoute('profil_choisir');
        }
        if ($profil->getPseudo() === null) {
            return $this->redirectToRoute('profil_nouveau');
        }

        $coeursEnv = $coeurRepository->findBy(['emetteur' => $profil], ['dateEnvoi' => 'DESC']);

        $coeurRec = $coeurRepository->findBy(['destinataire' => $profil], ['dateEnvoi' => 'DESC']);
        $matchs = $coeurRepository->findMatchs($profil);
        return $this->render('profils/coeurs.html.twig', [
            'mesCoeurs' => $coeursEnv,
            'coeurRec' => $coeurRec,
            'matchs' => $matchs,
        ]);
    }
}
