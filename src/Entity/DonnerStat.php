<?php

namespace App\Entity;

use App\Repository\DonnerStatRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DonnerStatRepository::class)]
class DonnerStat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?Item $IdItem = null;

    #[ORM\ManyToOne]
    private ?Statistique $IdStat = null;

    #[ORM\Column]
    private ?int $Valeur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdItem(): ?Item
    {
        return $this->IdItem;
    }

    public function setIdItem(?Item $IdItem): static
    {
        $this->IdItem = $IdItem;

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

    public function getValeur(): ?int
    {
        return $this->Valeur;
    }

    public function setValeur(int $Valeur): static
    {
        $this->Valeur = $Valeur;

        return $this;
    }
}
