<?php

namespace App\Repository;

use App\Entity\Coeur;

use App\Entity\Profil;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Coeur>
 */
class CoeurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Coeur::class);
    }

    /**
     * @return array<int, int>
     */
    public function getDestinatairesLikes(int $emetteurId): array
    {
        return $this->createQueryBuilder('c')
            ->select('IDENTITY(c.destinataire)')
            ->andWhere('IDENTITY(c.emetteur) = :emetteurId')
            ->setParameter('emetteurId', $emetteurId)
            ->getQuery()
            ->getSingleColumnResult();
    }

    public function lesPlusAimes(int $limite = 3): array
    {
        // Un cœur reçu compte une occurrence; le classement est limité au nombre demandé.
        return $this->createQueryBuilder('c')
            ->select('d.pseudo AS pseudo, COUNT(c.id) AS nombre')
            ->join('c.destinataire', 'd')
            ->groupBy('d.id, d.pseudo')
            ->orderBy('nombre', 'DESC')
            ->setMaxResults($limite)
            ->getQuery()
            ->getArrayResult();
    }

    /** @return Profil[] */
    public function findMatchs(Profil $moi): array
    {
        $coeurs = $this->createQueryBuilder('c')
            ->select('c')
            ->innerJoin(Coeur::class, 'r', 'WITH',
                'r.emetteur = c.destinataire AND r.destinataire = c.emetteur')
            ->andWhere('c.emetteur = :moi')
            ->setParameter('moi', $moi)
            ->orderBy('c.dateEnvoi', 'DESC')
            ->getQuery()
            ->getResult();

        return array_values(array_map(
            static fn (Coeur $coeur): Profil => $coeur->getDestinataire(),
            $coeurs
        ));
    }


    //    /**
    //     * @return Coeur[] Returns an array of Coeur objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Coeur
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
