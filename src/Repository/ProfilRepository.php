<?php

namespace App\Repository;

use App\Entity\Profil;
use Doctrine\DBAL\Types\Types;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Profil>
 */
class ProfilRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Profil::class);
    }

    public function rechercher(string $recherche): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('LOWER(p.pseudo) LIKE LOWER(:recherche)')
            ->setParameter('recherche', '%' . $recherche . '%')
            ->orderBy('p.pseudo', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function compterParVille(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.ville AS ville, COUNT(p.id) AS nombre')
            ->andWhere('p.actif = :actif')
            ->setParameter('actif', true)
            ->groupBy('p.ville')
            ->orderBy('nombre', 'DESC')
            ->getQuery()
            ->getArrayResult();
    }

    /**
     * @param int[] $exclus
     *
     * @return Profil[]
     */
    public function decouvrir(array $exclus, string $ville, ?int $ageMin, ?int $ageMax): array
    {
        $aujourdhui = new \DateTimeImmutable('today');
        $qb = $this->createQueryBuilder('p')
            ->andWhere('p.actif = :actif')
            ->setParameter('actif', true)
            ->orderBy('p.date_inscription', 'DESC');

        if ($exclus !== []) {
            $qb->andWhere('p.id NOT IN (:exclus)')
                ->setParameter('exclus', $exclus);
        }
        if ($ville !== '') {
            $qb->andWhere('LOWER(p.ville) LIKE LOWER(:ville)')
                ->setParameter('ville', '%' . $ville . '%');
        }
        if ($ageMin !== null) {
            $qb->andWhere('p.date_naissance <= :neAvant')
                ->setParameter(
                    'neAvant',
                    $aujourdhui->modify("-{$ageMin} years"),
                    Types::DATE_IMMUTABLE
                );
        }
        if ($ageMax !== null) {
            $qb->andWhere('p.date_naissance > :neApres')
                ->setParameter(
                    'neApres',
                    $aujourdhui->modify("-" . ($ageMax + 1) . " years"),
                    Types::DATE_IMMUTABLE
                );
        }

        return $qb->getQuery()->getResult();
    }


    //    /**
    //     * @return Profil[] Returns an array of Profil objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Profil
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
