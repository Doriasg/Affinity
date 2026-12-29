<?php

namespace App\Command;

use App\Entity\Profil;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:charger-profils',
    description: 'Charge trente utilisateurs complets avec leurs profils.',
)]
class ChargerProfilsCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $projectDir = dirname(__DIR__, 2);
        $uploadsDir = $projectDir . '/public/uploads';
        $imagesDir = $projectDir . '/public/images';

        if (!is_dir($uploadsDir) && !mkdir($uploadsDir, 0775, true) && !is_dir($uploadsDir)) {
            $io->error('Impossible de créer le dossier public/uploads.');

            return Command::FAILURE;
        }

        $photos = [
            'hustle-bee-portrait.jpg',
            'about_img.jpg',
            'hero1.jpg',
            'hero2.jpg',
            'hero3.jpg',
            'design-work.jpg',
            'design-workspace.jpg',
            'dashboard-project.jpg',
            'app-design.jpg',
            'campus.jpg',
            'coding-bootcamp.jpg',
            'creative-studio.jpg',
            'creative-workspace.jpg',
            'digital-agency.jpg',
            'notely-app.jpg',
            'react-development.jpg',
            'soundwave-radio.jpg',
            'tailwind-css.jpg',
            'trackwise-dashboard.jpg',
            'wordpress-themes.jpg',
            'backend-code.jpg',
            'code-on-screen.jpg',
            'javascript.jpg',
            'version-control.jpg',
            'bloom-petal-project.jpg',
            'icon.jpg',
            'icon-2.jpg',
            'icon-3.jpg',
            'online-learning.jpg',
            'design-workspace.jpg',
        ];

        $profils = [
            ['Lune29', 'monsieur', '1998-05-12', 'Brest', 'Cinéma, randonnée et longues discussions au bord de l’océan.'],
            ['Pixel35', 'madame', '1995-11-03', 'Rennes', 'Amatrice de jeux vidéo, de cuisine maison et de belles découvertes.'],
            ['Maree29', 'madame', '2000-02-18', 'Brest', 'Musique, voile et moments simples au bord de la mer.'],
            ['Escapade', 'monsieur', '1993-08-21', 'Quimper', 'Voyages, lecture et rencontres authentiques.'],
            ['Camille_R', 'madame', '1997-03-14', 'Nantes', 'Photographie, cafés chaleureux et promenades en ville.'],
            ['AlexVoyage', 'monsieur', '1991-09-26', 'Paris', 'Grand voyageur, passionné de gastronomie et de nouvelles cultures.'],
            ['SoleilDuSud', 'madame', '1996-06-08', 'Montpellier', 'Danse, plages et sorties entre amis.'],
            ['ThomasB', 'monsieur', '1994-12-19', 'Lyon', 'Randonnée, technologie et concerts.'],
            ['MarieBleu', 'madame', '1999-01-30', 'Bordeaux', 'Art, littérature et bons restaurants.'],
            ['NicoLo', 'monsieur', '1992-04-17', 'Toulouse', 'Cuisine, sport et escapades le week-end.'],
            ['JuliaDream', 'madame', '1998-10-11', 'Nice', 'Mode, voyages et musique live.'],
            ['LeoNature', 'monsieur', '1995-07-22', 'Grenoble', 'Montagne, escalade et nature.'],
            ['EmmaSmile', 'madame', '2000-03-05', 'Lille', 'Sourire facile, danse et séries.'],
            ['PaulOcean', 'monsieur', '1993-05-29', 'La Rochelle', 'Voile, surf et découverte de nouveaux lieux.'],
            ['ClaraRose', 'madame', '1997-08-16', 'Strasbourg', 'Fleurs, décoration et petits-déjeuners gourmands.'],
            ['YannArt', 'monsieur', '1990-11-09', 'Marseille', 'Art contemporain, photographie et bonne cuisine.'],
            ['AnaBelle', 'madame', '1996-02-24', 'Paris', 'Théâtre, voyages et belles conversations.'],
            ['MaxMusic', 'monsieur', '1994-01-18', 'Lyon', 'Guitare, concerts et sorties culturelles.'],
            ['InesLibre', 'madame', '1999-09-07', 'Nantes', 'Yoga, lecture et weekends au vert.'],
            ['RomainC', 'monsieur', '1992-06-12', 'Bordeaux', 'Cuisine du monde, vélo et cinéma.'],
            ['SarahLune', 'madame', '1995-04-02', 'Toulouse', 'Astronomie, musique et balades.'],
            ['HugoZen', 'monsieur', '1997-12-15', 'Montpellier', 'Running, méditation et bons cafés.'],
            ['NoraVibes', 'madame', '2001-01-27', 'Nice', 'Voyages, plage et photographie.'],
            ['ArthurSky', 'monsieur', '1993-10-23', 'Grenoble', 'Randonnée, ski et jeux de société.'],
            ['ManonM', 'madame', '1998-07-31', 'Lille', 'Cuisine, shopping et sorties entre amis.'],
            ['DavidSport', 'monsieur', '1991-03-20', 'Paris', 'Football, tennis et découvertes culinaires.'],
            ['LouiseC', 'madame', '1996-11-25', 'Rennes', 'Lecture, jardins et fêtes familiales.'],
            ['KevinTech', 'monsieur', '1994-08-06', 'Nantes', 'Développement, jeux vidéo et science-fiction.'],
            ['MayaSun', 'madame', '1999-05-13', 'Marseille', 'Natation, soleil et nouvelles rencontres.'],
            ['SamRiver', 'monsieur', '1992-02-28', 'La Rochelle', 'Pêche, vélo et musique acoustique.'],
        ];

        $userRepository = $this->em->getRepository(User::class);
        $profilRepository = $this->em->getRepository(Profil::class);
        $count = 0;

        foreach ($profils as $index => [$pseudo, $civilite, $date, $ville, $description]) {
            $email = strtolower($pseudo) . '@example.fr';
            $photoSource = $imagesDir . '/' . $photos[$index];
            $photoName = sprintf('profil-%02d-%s', $index + 1, basename($photoSource));

            if ($profilRepository->findOneBy(['pseudo' => $pseudo]) || $userRepository->findOneBy(['email' => $email])) {
                continue;
            }

            if (!is_file($photoSource)) {
                $io->warning(sprintf('Image introuvable : %s', $photoSource));
                continue;
            }

            copy($photoSource, $uploadsDir . '/' . $photoName);

            $user = new User();
            $user->setEmail($email);
            $user->setRoles(['ROLE_USER']);
            $user->setIsVerified(true);
            $user->setPassword($this->passwordHasher->hashPassword($user, 'Affinty2026!'));

            $profil = new Profil();
            $profil->setUser($user);
            $profil->setPseudo($pseudo);
            $profil->setCivilite($civilite);
            $profil->setEmail($email);
            $profil->setDateNaissance(new \DateTimeImmutable($date));
            $profil->setVille($ville);
            $profil->setDescription($description);
            $profil->setPhoto($photoName);

            $this->em->persist($user);
            $this->em->persist($profil);
            ++$count;
        }

        $this->em->flush();
        $io->success(sprintf('%d utilisateurs et profils ont été ajoutés.', $count));

        return Command::SUCCESS;
    }
}
