<?php

namespace App\Entity;

use App\Repository\PossedeStatBaseRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PossedeStatBaseRepository::class)]
class PossedeStatBase
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?Personnage $IdPersonnage = null;

    #[ORM\ManyToOne]
    private ?Statistique $IdStat = null;

    #[ORM\Column]
    private ?int $ValeurBase = null;

    #[ORM\Column]
    private ?float $CroissanceParNiveau = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getIdStat(): ?Statistique
    {
        return $this->IdStat;
    }

    public function setIdStat(?Statistique $IdStat): static
    {
        $this->IdStat = $IdStat;

        return $this;
    }

    public function getValeurBase(): ?int
    {
        return $this->ValeurBase;
    }

    public function setValeurBase(int $ValeurBase): static
    {
        $this->ValeurBase = $ValeurBase;

        return $this;
    }

    public function getCroissanceParNiveau(): ?float
    {
        return $this->CroissanceParNiveau;
    }

    public function setCroissanceParNiveau(float $CroissanceParNiveau): static
    {
        $this->CroissanceParNiveau = $CroissanceParNiveau;

        return $this;
    }
}
