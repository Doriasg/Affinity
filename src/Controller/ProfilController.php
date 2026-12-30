<?php

namespace App\Controller;

use App\Entity\Profil;
use App\Repository\BlocageRepository;
use App\Repository\ProfilRepository;
use App\Repository\CoeurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfilController extends AbstractController
{
    private const CIVILITES = ['monsieur', 'madame'];
    private const PHOTO_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    private const MAX_PHOTO_SIZE = 2 * 1024 * 1024;

    #[Route('/explorer', name: 'explorer', methods: ['GET'])]
    public function index(
        Request $request,
        ProfilRepository $repo,
        CoeurRepository $coeurRepo,
        BlocageRepository $blocageRepo
    ): Response {
        $ville = trim((string) $request->query->get('ville', ''));
        $coeursEnvoyes = [];
        $profilUtilisateur = $this->getUser()?->getProfil();
        $ageMin = $request->query->get('age_min');
        $ageMax = $request->query->get('age_max');
        $ageMin = $ageMin === null || $ageMin === '' ? null : filter_var($ageMin, FILTER_VALIDATE_INT);
        $ageMax = $ageMax === null || $ageMax === '' ? null : filter_var($ageMax, FILTER_VALIDATE_INT);
        $erreurAge = $ageMin === false || $ageMax === false
            || ($ageMin !== null && $ageMax !== null && $ageMin > $ageMax);
        $exclus = [];

        if ($profilUtilisateur !== null) {
            $coeursEnvoyes = $coeurRepo->getDestinatairesLikes($profilUtilisateur->getId());
            // Découvrir exclut soi-même, les personnes déjà likées et les deux sens du blocage.
            $exclus = array_merge(
                [$profilUtilisateur->getId()],
                $coeursEnvoyes,
                $blocageRepo->idsVisiblesPour($profilUtilisateur),
                $blocageRepo->idsQuiOntBloque($profilUtilisateur)
            );
        }

        return $this->render('profils/explorer.html.twig', [
            'profils' => $erreurAge ? [] : $repo->decouvrir($exclus, $ville, $ageMin ?: null, $ageMax ?: null),
            'ville' => $ville,
            'coeursEnvoyes' => $coeursEnvoyes,
            'ageMin' => $ageMin === false ? '' : $ageMin,
            'ageMax' => $ageMax === false ? '' : $ageMax,
            'erreurAge' => $erreurAge,
        ]);
    }

    #[Route('/choisir-profil', name: 'profil_choisir', methods: ['GET', 'POST'])]
    public function choisirProfil(
        Request $request,
        ProfilRepository $repo,
        EntityManagerInterface $em
    ): Response {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        if ($request->isMethod('POST')) {
            $profil = $repo->find((int) $request->request->get('profil_id'));
            if (!$this->isCsrfTokenValid('profil_choisir', (string) $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Jeton CSRF invalide.');
            }
            if (!$profil || $profil->getPseudo() === null) {
                throw $this->createNotFoundException('Profil introuvable.');
            }

            $profilActuel = $user->getProfil();
            if ($profilActuel !== null && $profilActuel->getPseudo() === null) {
                $profilActuel->setUser(null);
            }
            $profil->setUser($user);
            $em->flush();

            return $this->redirectToRoute('coeur_mes_coeurs');
        }

        return $this->render('profils/choisir.html.twig', [
            'profils' => $repo->findBy(['user' => null], ['pseudo' => 'ASC']),
        ]);
    }
    #[Route('/view_profil', name: 'mon_profil', methods: ['GET'])]
    public function ownProfil(ProfilRepository $repo): Response
    {
        $user = $this->getUser();
        if (!$user || $user->getProfil() === null) {
            return $this->redirectToRoute('app_login');
        }

        $profil = $user->getProfil();
        if ($profil->getPseudo() === null) {
            return $this->redirectToRoute('profil_nouveau');
        }

        return $this->render('profils/user.html.twig', [
            'profil' => $profil,
        ]);
    }

    #[Route('/profils/{id<\d+>}', name: 'profil', methods: ['GET'])]
    public function viewProfil(
        ProfilRepository $repo,
        CoeurRepository $coeurRepo,
        int $id
    ): Response
    {
        $profil = $repo->find($id);

        if ($profil === null) {
            throw $this->createNotFoundException('Profil non trouvé');
        }

        $coeurEnvoye = false;
        $profilCourant = $this->getUser()?->getProfil();
        if ($profilCourant !== null) {
            $coeurEnvoye = $coeurRepo->findOneBy([
                'emetteur' => $profilCourant,
                'destinataire' => $profil,
            ]) !== null;
        }

        return $this->render('profils/profil.html.twig', [
            'profil' => $profil,
            'coeurEnvoye' => $coeurEnvoye,
        ]);
    }

    #[Route('/profils/{id<\d+>}/bloquer', name: 'profil_bloquer', methods: ['POST'])]
    public function bloquer(
        Request $request,
        int $id,
        ProfilRepository $repo,
        BlocageRepository $blocageRepo,
        EntityManagerInterface $em
    ): Response {
        $user = $this->getUser();
        $profil = $repo->find($id);

        if (!$user || !$user->getProfil()) {
            throw $this->createAccessDeniedException('Vous devez avoir un profil.');
        }
        if (!$profil) {
            throw $this->createNotFoundException('Profil introuvable.');
        }
        if (!$this->isCsrfTokenValid('profil_bloquer_' . $id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $bloquant = $user->getProfil();
        if ($bloquant === $profil) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas bloquer votre propre profil.');
        }
        if ($blocageRepo->existe($bloquant, $profil)) {
            $this->addFlash('warning', 'Ce profil est déjà bloqué.');

            return $this->redirectToRoute('explorer');
        }

        $blocage = new \App\Entity\Blocage();
        $blocage->setBloquant($bloquant);
        $blocage->setBloque($profil);
        $em->persist($blocage);
        $em->flush();

        $this->addFlash('success', 'Le profil a été bloqué.');

        return $this->redirectToRoute('explorer');
    }

    #[Route('/nouveau', name: 'profil_nouveau', methods: ['GET', 'POST'])]
    public function nouveau(
        Request $request,
        ProfilRepository $repo,
        EntityManagerInterface $em
    ): Response {
        // Un nouveau compte possède déjà un Profil associé, mais ses données restent à compléter.
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $erreurs = [];
        $profil = $user->getProfil();
        $valeurs = [
            'pseudo' => $profil?->getPseudo() ?? '',
            'civilite' => $this->normalizeCivilite($profil?->getCivilite()),
            'email' => $user->getEmail() ?? '',
            'date_naissance' => $profil?->getDateNaissance()?->format('Y-m-d') ?? '',
            'ville' => $profil?->getVille() ?? '',
            'description' => $profil?->getDescription() ?? '',
        ];

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid(
                'profil_nouveau',
                $request->request->get('_token')
            )) {
                throw $this->createAccessDeniedException('Jeton CSRF invalide');
            }

            $valeurs = $this->getSubmittedValues($request);
            $valeurs['civilite'] = $this->normalizeCivilite($valeurs['civilite']);
            $dateNaissance = $this->validateProfileData($valeurs, $repo, $erreurs);

            /** @var UploadedFile|null $photo */
            $photo = $request->files->get('photo');
            $extensionPhoto = $this->validatePhoto($photo, $erreurs);

            if ($erreurs === [] && $dateNaissance !== null) {
                if ($profil === null) {
                    $profil = new Profil();
                    $profil->setUser($user);
                }

                $profil->setPseudo($valeurs['pseudo']);
                $profil->setCivilite($valeurs['civilite']);
                $profil->setEmail($valeurs['email']);
                $profil->setDateNaissance($dateNaissance);
                $profil->setVille($valeurs['ville']);
                $profil->setDescription($valeurs['description']);

                if ($photo !== null && $extensionPhoto !== null) {
                    $profil->setPhoto($this->storePhoto($photo, $extensionPhoto));
                }

                if (!$em->contains($profil)) {
                    $em->persist($profil);
                }
                $em->flush();

                return $this->redirectToRoute('mon_profil');
            }
        }

        return $this->render('profils/formulaire.html.twig', [
            'titre' => 'Compléter votre profil',
            'valeurs' => $valeurs,
            'action' => 'profil_nouveau',
            'erreurs' => $erreurs,
            'parametres' => [],
            'token_id' => 'profil_nouveau',
        ]);
    }

    #[Route('/profils/{id<\d+>}/modifier', name: 'profil_modifier', methods: ['GET', 'POST'])]
    public function modifier(
        Request $request,
        int $id,
        ProfilRepository $repo,
        EntityManagerInterface $em
    ): Response {
        $user = $this->getUser();
        $profil = $repo->find($id);

        if ($profil === null) {
            throw $this->createNotFoundException('Profil non trouvé');
        }

        $erreurs = [];
        $valeurs = [
            'pseudo' => $profil->getPseudo() ?? '',
            'civilite' => $this->normalizeCivilite($profil->getCivilite()),
            'email' => $profil->getEmail() ?? '',
            'date_naissance' => $profil->getDateNaissance()?->format('Y-m-d') ?? '',
            'ville' => $profil->getVille() ?? '',
            'description' => $profil->getDescription() ?? '',
        ];

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid(
                'profil_modifier',
                $request->request->get('_token')
            )) {
                throw $this->createAccessDeniedException('Jeton CSRF invalide');
            }
            $valeurs = $this->getSubmittedValues($request);
            $valeurs['civilite'] = $this->normalizeCivilite($valeurs['civilite']);
            $dateNaissance = $this->validateProfileData($valeurs, $repo, $erreurs, $profil);

            /** @var UploadedFile|null $photo */
            $photo = $request->files->get('photo');
            $extensionPhoto = $this->validatePhoto($photo, $erreurs);

            if ($erreurs === [] && $dateNaissance !== null) {
                $profil->setPseudo($valeurs['pseudo']);
                $profil->setCivilite($valeurs['civilite']);
                $profil->setEmail($valeurs['email']);
                $profil->setDateNaissance($dateNaissance);
                $profil->setVille($valeurs['ville']);
                $profil->setDescription($valeurs['description']);

                if ($photo !== null && $extensionPhoto !== null) {
                    $profil->setPhoto($this->storePhoto($photo, $extensionPhoto));
                }

                $em->flush();

                return $this->redirectToRoute('mon_profil');
            }
        }

        return $this->render('profils/formulaire.html.twig', [
            'titre' => 'Modifier le profil',
            'valeurs' => $valeurs,
            'action' => 'profil_modifier',
            'erreurs' => $erreurs,
            'parametres' => ['id' => $profil->getId()],
            'token_id' => 'profil_modifier',
            'user' => $user,
        ]);
    }

    private function normalizeCivilite(?string $civilite): string
    {
        return match (strtolower(trim((string) $civilite))) {
            'm', 'monsieur' => 'monsieur',
            'mme', 'madame' => 'madame',
            default => '',
        };
    }

    /**
     * @return array{pseudo: string, civilite: string, email: string, date_naissance: string, ville: string, description: string}
     */
    private function getSubmittedValues(Request $request): array
    {
        return [
            'pseudo' => trim((string) $request->request->get('pseudo', '')),
            'civilite' => trim((string) $request->request->get('civilite', '')),
            'email' => trim((string) $request->request->get('email', '')),
            'date_naissance' => trim((string) $request->request->get('date_naissance', '')),
            'ville' => trim((string) $request->request->get('ville', '')),
            'description' => trim((string) $request->request->get('description', '')),
        ];
    }

    /**
     * @param array{pseudo: string, civilite: string, email: string, date_naissance: string, ville: string, description: string} $valeurs
     * @param list<string> $erreurs
     */
    private function validateProfileData(
        array $valeurs,
        ProfilRepository $repo,
        array &$erreurs,
        ?Profil $profilActuel = null
    ): ?\DateTimeImmutable {
        if ($valeurs['pseudo'] === '') {
            $erreurs['pseudo'] = 'Le pseudo est obligatoire.';
        } elseif (strlen($valeurs['pseudo']) > 50) {
            $erreurs['pseudo'] = 'Le pseudo ne peut pas dépasser 50 caractères.';
        } else {
            $profilExistant = $repo->findOneBy(['pseudo' => $valeurs['pseudo']]);

            if (
                $profilExistant !== null
                && $profilExistant->getId() !== $profilActuel?->getId()
            ) {
                $erreurs['pseudo'] = 'Ce pseudo est déjà utilisé.';
            }
        }

        if (!in_array($valeurs['civilite'], self::CIVILITES, true)) {
            $erreurs['civilite'] = 'La civilité sélectionnée n’est pas valide.';
        }

        if ($valeurs['email'] === '') {
            $erreurs['email'] = 'L’adresse email est obligatoire.';
        } elseif (
            filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false
            || strlen($valeurs['email']) > 180
        ) {
            $erreurs['email'] = 'L’adresse email n’est pas valide.';
        }

        if ($valeurs['date_naissance'] === '') {
            $erreurs['date_naissance'] = 'La date de naissance est obligatoire.';

            return null;
        }

        $dateNaissance = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $valeurs['date_naissance']
        );
        $erreursDate = \DateTimeImmutable::getLastErrors();

        if (
            $dateNaissance === false
            || (
                $erreursDate !== false
                && ($erreursDate['warning_count'] > 0 || $erreursDate['error_count'] > 0)
            )
            || $dateNaissance->format('Y-m-d') !== $valeurs['date_naissance']
        ) {
            $erreurs['date_naissance'] = 'La date de naissance n’est pas valide.';

            return null;
        }

        $aujourdhui = new \DateTimeImmutable();

        if ($dateNaissance > $aujourdhui || $dateNaissance->diff($aujourdhui)->y < 18) {
            $erreurs['date_naissance'] = 'Vous devez avoir au moins 18 ans pour créer un profil.';
        }

        if ($valeurs['ville'] === '') {
            $erreurs['ville'] = 'La ville est obligatoire.';
        } elseif (strlen($valeurs['ville']) > 100) {
            $erreurs['ville'] = 'La ville ne peut pas dépasser 100 caractères.';
        }

        if ($valeurs['description'] === '') {
            $erreurs['description'] = 'La présentation est obligatoire.';
        }

        return $dateNaissance;
    }

    /**
     * @param list<string> $erreurs
     */
    private function validatePhoto(?UploadedFile $photo, array &$erreurs): ?string
    {
        if ($photo === null) {
            return null;
        }

        if (!$photo->isValid()) {
            $erreurs['photo'] = 'Le téléversement de la photo a échoué.';

            return null;
        }

        $extension = self::PHOTO_EXTENSIONS[$photo->getMimeType()] ?? null;

        if ($extension === null) {
            $erreurs['photo'] = 'Format non autorisé (JPEG, PNG ou WebP).';
        }

        $taille = $photo->getSize();

        if ($taille === null || $taille > self::MAX_PHOTO_SIZE) {
            $erreurs['photo'] = 'Image trop lourde (2 Mo maximum).';
        }

        return $extension;
    }

    private function storePhoto(UploadedFile $photo, string $extension): string
    {
        $repertoire = $this->getParameter('kernel.project_dir') . '/public/uploads';

        if (!is_dir($repertoire) && !mkdir($repertoire, 0775, true) && !is_dir($repertoire)) {
            throw new \RuntimeException(sprintf('Impossible de créer le répertoire %s.', $repertoire));
        }

        $nomFichier = bin2hex(random_bytes(16)) . '.' . $extension;
        $photo->move($repertoire, $nomFichier);

        return $nomFichier;
    }
}
