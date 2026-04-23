<?php

namespace App\Entity;

use App\Repository\GererRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GererRepository::class)]
class Gerer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?Client $IdClient = null;

    #[ORM\ManyToOne]
    private ?Build $IdBuild = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdClient(): ?Client
    {
        return $this->IdClient;
    }

    public function setIdClient(?Client $IdClient): static
    {
        $this->IdClient = $IdClient;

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
