<?php

namespace App\Repository;

use App\Entity\Blocage;
use App\Entity\Profil;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Blocage>
 */
class BlocageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Blocage::class);
    }

    /**
     * @return int[]
     */
    public function idsVisiblesPour(Profil $profil): array
    {
        // Les profils bloqués par l'utilisateur ne doivent pas être proposés dans Découvrir.
        $rows = $this->createQueryBuilder('b')
            ->select('IDENTITY(b.bloque) AS bloqueId')
            ->andWhere('b.bloquant = :profil')
            ->setParameter('profil', $profil)
            ->getQuery()
            ->getScalarResult();

        return array_map(static fn (array $row): int => (int) $row['bloqueId'], $rows);
    }

    /**
     * @return int[]
     */
    public function idsQuiOntBloque(Profil $profil): array
    {
        $rows = $this->createQueryBuilder('b')
            ->select('IDENTITY(b.bloquant) AS bloquantId')
            ->andWhere('b.bloque = :profil')
            ->setParameter('profil', $profil)
            ->getQuery()
            ->getScalarResult();

        return array_map(static fn (array $row): int => (int) $row['bloquantId'], $rows);
    }

    public function existe(Profil $bloquant, Profil $bloque): bool
    {
        return $this->count([
            'bloquant' => $bloquant,
            'bloque' => $bloque,
        ]) > 0;
    }
}
