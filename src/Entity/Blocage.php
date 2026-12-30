<?php

namespace App\Entity;

use App\Repository\BlocageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BlocageRepository::class)]
#[ORM\UniqueConstraint(name: 'blocage_unique', columns: ['bloquant_id', 'bloque_id'])]
class Blocage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Profil $bloquant = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Profil $bloque = null;

    #[ORM\Column]
    private \DateTimeImmutable $dateBlocage;

    public function __construct()
    {
        $this->dateBlocage = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBloquant(): ?Profil
    {
        return $this->bloquant;
    }

    public function setBloquant(Profil $bloquant): static
    {
        $this->bloquant = $bloquant;

        return $this;
    }

    public function getBloque(): ?Profil
    {
        return $this->bloque;
    }

    public function setBloque(Profil $bloque): static
    {
        $this->bloque = $bloque;

        return $this;
    }

    public function getDateBlocage(): \DateTimeImmutable
    {
        return $this->dateBlocage;
    }
}
