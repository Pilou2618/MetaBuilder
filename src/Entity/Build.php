<?php

namespace App\Entity;

use App\Repository\BuildRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BuildRepository::class)]
class Build
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $NomBuild = null;

    #[ORM\Column]
    private ?\DateTime $DateCreation = null;

    #[ORM\Column]
    private ?int $NiveauxCible = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Personnage $IdPersonnage = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomBuild(): ?string
    {
        return $this->NomBuild;
    }

    public function setNomBuild(string $NomBuild): static
    {
        $this->NomBuild = $NomBuild;

        return $this;
    }

    public function getDateCreation(): ?\DateTime
    {
        return $this->DateCreation;
    }

    public function setDateCreation(\DateTime $DateCreation): static
    {
        $this->DateCreation = $DateCreation;

        return $this;
    }

    public function getNiveauxCible(): ?int
    {
        return $this->NiveauxCible;
    }

    public function setNiveauxCible(int $NiveauxCible): static
    {
        $this->NiveauxCible = $NiveauxCible;

        return $this;
    }

    public function getIdPersonnage(): ?Personnage
    {
        return $this->IdPersonnage;
    }

    public function setIdPersonnage(?Personnage $IdPersonnage): static
    {
        $this->IdPersonnage = $IdPersonnage;

        return $this;
    }
}
