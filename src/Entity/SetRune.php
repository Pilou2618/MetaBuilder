<?php

namespace App\Entity;

use App\Repository\SetRuneRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SetRuneRepository::class)]
class SetRune
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?Build $IdBuild = null;

    #[ORM\ManyToOne]
    private ?ArbreRune $IdArbre = null;

    #[ORM\Column]
    private ?int $NbArbre = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getIdArbre(): ?ArbreRune
    {
        return $this->IdArbre;
    }

    public function setIdArbre(?ArbreRune $IdArbre): static
    {
        $this->IdArbre = $IdArbre;

        return $this;
    }

    public function getNbArbre(): ?int
    {
        return $this->NbArbre;
    }

    public function setNbArbre(int $NbArbre): static
    {
        $this->NbArbre = $NbArbre;

        return $this;
    }
}
