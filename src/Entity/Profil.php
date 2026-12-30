<?php

namespace App\Entity;

use App\Repository\ProfilRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProfilRepository::class)]
class Profil
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true, nullable: true)]
    private ?string $pseudo = null;

    #[ORM\Column(nullable: true)]
    private ?string $civilite = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $date_naissance = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $ville = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $date_inscription = null;

    #[ORM\Column]
    private bool $actif = true;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;
    #[ORM\OneToOne(inversedBy: 'profil', cascade: ['persist'])]
#[ORM\JoinColumn(nullable: true)]
private ?User $user = null;

    /**
     * @var Collection<int, Coeur>
     */
    #[ORM\OneToMany(targetEntity: Coeur::class, mappedBy: 'emetteur', cascade: ['remove'])]
    private Collection $coeurs;

public function getUser(): ?User { return $this->user; }
public function setUser(?User $user): self { $this->user = $user; return $this; }
    // Initialise les valeurs propres à un nouveau profil.
    public function __construct()
    {
     $this->date_inscription = new \DateTimeImmutable();
     $this->actif = true;
     $this->coeurs = new ArrayCollection();
}

    // Getters et setters du profil.
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getPseudo(): ?string
    {
        return $this->pseudo;
    }
     public function setPseudo(string $pseudo): self
    {
        $this->pseudo = $pseudo;

        return $this;
    }
    public function getCivilite(): ?string
    {
        return $this->civilite;
    }
    public function setCivilite(string $civilite): self
    {
        $this->civilite = $civilite;
        return $this;
    }
    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }
    public function getPhoto(): ?string
    {
        return $this->photo;
    }
    public function setPhoto(?string $photo): self
    {
        $this->photo = $photo;
        return $this;
    }
   
    public function getDateNaissance(): ?\DateTimeImmutable
    {
        return $this->date_naissance;
    }
    public function setDateNaissance(\DateTimeImmutable $date_naissance): self
    {
        $this->date_naissance = $date_naissance; 
        return $this; 
    }
    public function getAge(): int
    {
        return $this->date_naissance?->diff(new \DateTimeImmutable())->y ?? 0;
    }
    public function getVille(): ?string
    {
        return $this->ville;
    }
    public function setVille(string $ville): self{
        
        $this->ville = $ville;

        return $this;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }
    public function getDateInscription(): ?\DateTimeImmutable
    {
        return $this->date_inscription;
    }
    public function setDateInscription(\DateTimeImmutable $date_inscription): self
    {
        $this->date_inscription = $date_inscription;
        return $this;
    }
    public function isActif(): bool
    {
        return $this->actif;
    }
    public function setActif(bool $actif): self
    {
        $this->actif = $actif;
        return $this;
    }

    /**
     * @return Collection<int, Coeur>
     */
    public function getCoeurs(): Collection
    {
        return $this->coeurs;
    }

    public function addCoeur(Coeur $coeur): static
    {
        if (!$this->coeurs->contains($coeur)) {
            $this->coeurs->add($coeur);
            $coeur->setEmetteur($this);
        }

        return $this;
    }

    public function removeCoeur(Coeur $coeur): static
    {
        if ($this->coeurs->removeElement($coeur)) {
            // set the owning side to null (unless already changed)
            if ($coeur->getEmetteur() === $this) {
                $coeur->setEmetteur(null);
            }
        }

        return $this;
    }
    
    
}
