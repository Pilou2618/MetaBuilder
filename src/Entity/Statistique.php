<?php

namespace App\Entity;

use App\Repository\StatistiqueRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StatistiqueRepository::class)]
class Statistique
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $NomStat = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomStat(): ?string
    {
        return $this->NomStat;
    }

    public function setNomStat(string $NomStat): static
    {
        $this->NomStat = $NomStat;

        return $this;
    }
}
