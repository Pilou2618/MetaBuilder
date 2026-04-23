<?php

namespace App\Entity;

use App\Repository\AppartientRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AppartientRepository::class)]
class Appartient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?Item $idItem = null;

    #[ORM\ManyToOne]
    private ?Build $IdBuild = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdItem(): ?Item
    {
        return $this->idItem;
    }

    public function setIdItem(?Item $idItem): static
    {
        $this->idItem = $idItem;

        return $this;
    }

    public function getIdBuild(): ?Build
    {
        return $this->IdBuild;
    }

    public function setIdBuild(?Build $IdBuild): static
    {
        $this->IdBuild = $IdBuild;

        return $this;
    }
}
