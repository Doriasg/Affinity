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
            'profil1.jpg',
            'profil2.jpg',
            'profil3.jpg',
            'profil4.jpg',
            'profil5.jpg',
            'profil6.jpg',
            'profil7.jpg',
            'profil8.jpg',
            'profil9.jpg',
            'profil10.jpg',
            'profil11.jpg',
            'profil12.jpg',
            'profil13.jpg',
            'profil14.jpg',
            'profil15.jpg',
            'profil16.jpg',
            
        ];

        $profils = [
            ['Lune29', 'monsieur', '1998-05-12', 'Brest', 'J’aime les films qui font réfléchir, les longues randonnées au bord de l’océan et les conversations qui durent jusque tard le soir. Je recherche une personne curieuse, chaleureuse et disponible pour partager de beaux moments.'],
            ['Pixel35', 'madame', '1995-11-03', 'Rennes', 'Amatrice de jeux vidéo, de cuisine maison et de découvertes culturelles, j’aime organiser des soirées conviviales autour d’un bon repas. J’apprécie l’humour, la spontanéité et les échanges sincères avec une personne attentive.'],
            ['Maree29', 'madame', '2000-02-18', 'Brest', 'La musique et la voile occupent une grande place dans ma vie, tout comme les moments simples au bord de la mer. Je souhaite rencontrer quelqu’un de doux, de passionné et prêt à découvrir de nouvelles activités à deux.'],
            ['Escapade', 'monsieur', '1993-08-21', 'Quimper', 'Passionné de voyages et de lecture, j’aime partir à l’improviste découvrir un village, un musée ou une bonne adresse locale. Je recherche une relation sincère basée sur la confiance, le dialogue et le partage.'],
            ['Camille_R', 'madame', '1997-03-14', 'Nantes', 'La photographie me permet de capturer les petits instants du quotidien, surtout lors de promenades dans la ville. J’aime les cafés chaleureux, les sorties culturelles et les conversations profondes avec une personne bienveillante.'],
            ['AlexVoyage', 'monsieur', '1991-09-26', 'Paris', 'Je suis grand voyageur et passionné de gastronomie, toujours prêt à goûter une nouvelle cuisine ou à découvrir une autre culture. J’aimerais partager ces aventures avec une personne ouverte d’esprit, drôle et attentive.'],
            ['SoleilDuSud', 'madame', '1996-06-08', 'Montpellier', 'Entre danse, plage et sorties entre amis, j’aime profiter pleinement de chaque journée. Je recherche quelqu’un d’enthousiaste, capable de rire facilement et d’apprécier autant les grandes sorties que les soirées tranquilles.'],
            ['ThomasB', 'monsieur', '1994-12-19', 'Lyon', 'La randonnée permet de me ressourcer, tandis que les technologies et les concerts nourrissent ma curiosité. J’aime échanger sur tous les sujets et rencontrer une personne authentique avec qui construire une belle complicité.'],
            ['MarieBleu', 'madame', '1999-01-30', 'Bordeaux', 'Je passe souvent mon temps libre dans les librairies, les musées ou autour d’une bonne table. J’apprécie les personnes sensibles, cultivées et joyeuses avec qui partager des expériences nouvelles et des discussions passionnantes.'],
            ['NicoLo', 'monsieur', '1992-04-17', 'Toulouse', 'J’aime cuisiner pour mes proches, faire du sport et improviser une escapade le week-end. Je cherche une relation simple et solide avec quelqu’un de positif, de loyal et qui aime profiter des petits plaisirs du quotidien.'],
            ['JuliaDream', 'madame', '1998-10-11', 'Nice', 'Entre mode, voyages et concerts, j’aime découvrir de nouveaux univers et sortir de ma zone de confort. Je souhaite rencontrer une personne créative, attentive et disponible pour vivre ensemble des moments aussi fun qu’authentiques.'],
            ['LeoNature', 'monsieur', '1995-07-22', 'Grenoble', 'La montagne et l’escalade sont mes principales sources d’énergie, mais j’aime aussi partager un bon repas après une journée bien remplie. Je recherche une personne aventurière, calme et sincère, avec qui construire à son rythme.'],
            ['EmmaSmile', 'madame', '2000-03-05', 'Lille', 'Mon sourire est souvent accompagné d’une envie de danser ou de découvrir une nouvelle série. J’aime les échanges légers mais sincères, les sorties improvisées et une personne qui sait apprécier la bonne humeur au quotidien.'],
            ['PaulOcean', 'monsieur', '1993-05-29', 'La Rochelle', 'La voile et le surf rythment mes journées dès que le temps le permet. J’apprécie les rencontres spontanées, les voyages en bord de mer et une personne avec qui partager aventure, respect et envie de découvrir.'],
            ['ClaraRose', 'madame', '1997-08-16', 'Strasbourg', 'J’aime les fleurs, la décoration et les petits-déjeuners gourmands qui permettent de prendre le temps le matin. Je suis à la recherche d’une personne douce, attentionnée et curieuse de connaître mes passions comme je veux connaître les siennes.'],
            ['YannArt', 'monsieur', '1990-11-09', 'Marseille', 'L’art contemporain et la photographie sont des passions que j’aime partager lors de visites ou de discussions. Je recherche une relation basée sur le respect, la curiosité et une bonne dose d’humour pour traverser ensemble les belles journées comme les plus calmes.'],
            ['AnaBelle', 'madame', '1996-02-24', 'Paris', 'Le théâtre, les voyages et les belles conversations me donnent beaucoup d’énergie. J’apprécie les personnes authentiques qui savent écouter, rire et partager leurs envies sans hésiter à sortir de leur routine.'],
            ['MaxMusic', 'monsieur', '1994-01-18', 'Lyon', 'Guitare en main, je suis toujours heureux de découvrir un nouveau groupe ou d’aller à un concert. J’aimerais rencontrer une personne passionnée, à l’écoute et ouverte aux sorties culturelles comme aux moments tranquilles à la maison.'],
            ['InesLibre', 'madame', '1999-09-07', 'Nantes', 'Le yoga, la lecture et les week-ends au vert m’aident à garder un équilibre dans ma vie. Je recherche une personne bienveillante, indépendante et intéressée par une relation honnête, progressive et pleine de petits moments précieux.'],
            ['RomainC', 'monsieur', '1992-06-12', 'Bordeaux', 'J’adore explorer de nouvelles cuisines, faire du vélo et choisir un film à la dernière minute. Je suis attiré par les échanges naturels, le partage des responsabilités et une complicité qui grandit avec le temps.'],
            ['SarahLune', 'madame', '1995-04-02', 'Toulouse', 'L’astronomie, la musique et les longues balades me permettent de ralentir et d’observer le monde autrement. Je souhaite rencontrer une personne sensible, curieuse et prête à construire une relation sincère, libre de toute pression.'],
            ['HugoZen', 'monsieur', '1997-12-15', 'Montpellier', 'Le running et la méditation font partie de mon équilibre, tout comme les bons cafés partagés avec des amis. J’apprécie les personnalités simples, honnêtes et positives qui aiment vivre chaque moment avec attention.'],
            ['NoraVibes', 'madame', '2001-01-27', 'Nice', 'Entre voyages, plage et photographie, je collectionne surtout les souvenirs avec les personnes que j’apprécie. Je recherche une relation légère au départ, mais profonde avec quelqu’un de généreux, drôle et prêt à découvrir ensemble de nouveaux horizons.'],
            ['ArthurSky', 'monsieur', '1993-10-23', 'Grenoble', 'Randonnée, ski et jeux de société font partie de mes loisirs préférés, surtout lorsqu’ils sont partagés. Je suis à la recherche d’une personne aventureuse, rassurante et attentive, avec qui passer des moments simples autant que mémorables.'],
            ['ManonM', 'madame', '1998-07-31', 'Lille', 'J’aime cuisiner, organiser des sorties entre amis et découvrir de nouveaux lieux dans ma région. Je recherche quelqu’un d’authentique, généreux et enthousiaste, avec qui partager une complicité durable et beaucoup de belles émotions.'],
            ['DavidSport', 'monsieur', '1991-03-20', 'Paris', 'Le football, le tennis et les découvertes culinaires rythment mes semaines. J’apprécie les relations simples et honnêtes, fondées sur la communication, le soutien mutuel et l’envie commune de profiter de la vie.'],
            ['LouiseC', 'madame', '1996-11-25', 'Rennes', 'La lecture, les jardins et les réunions familiales font partie de ce qui me rend heureuse. Je cherche une personne tendre, stable et drôle avec qui construire une relation attentionnée, respectueuse et pleine de projets.'],
            ['KevinTech', 'monsieur', '1994-08-06', 'Nantes', 'Passionné de développement, de jeux vidéo et de science-fiction, j’aime autant résoudre un problème qu’échanger sur une nouvelle idée. Je recherche une personne intelligente, drôle et ouverte d’esprit, avec qui partager discussions et aventures.'],
            ['MayaSun', 'madame', '1999-05-13', 'Marseille', 'La natation, le soleil et les nouvelles rencontres donnent du rythme à ma vie. Je suis une personne optimiste qui aime rire, voyager et découvrir quelqu’un progressivement, dans le respect et avec beaucoup de spontanéité.'],
            ['SamRiver', 'monsieur', '1992-02-28', 'La Rochelle', 'La pêche, le vélo et la musique acoustique me permettent de me sentir bien après une journée chargée. Je souhaite rencontrer une personne calme, sincère et enthousiaste avec qui partager des conversations profondes et des sorties simples.'],
        ];

        $userRepository = $this->em->getRepository(User::class);
        $profilRepository = $this->em->getRepository(Profil::class);
        $count = 0;

        foreach ($profils as $index => [$pseudo, $civilite, $date, $ville, $description]) {
            $email = strtolower($pseudo) . '@example.fr';
            $photoSource = $imagesDir . '/' . $photos[$index];
            $photoName = sprintf('profil-%02d-%s', $index + 1, basename($photoSource));
            $profilExistant = $profilRepository->findOneBy(['pseudo' => $pseudo]);

            if ($profilExistant !== null) {
                $profilExistant->setCivilite($civilite);
                $profilExistant->setEmail($email);
                $profilExistant->setDateNaissance(new \DateTimeImmutable($date));
                $profilExistant->setVille($ville);
                $profilExistant->setDescription($description);
                continue;
            }

            if ($userRepository->findOneBy(['email' => $email])) {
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
