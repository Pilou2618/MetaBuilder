<?php

namespace App\Entity;

use App\Repository\ArbreRuneRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArbreRuneRepository::class)]
class ArbreRune
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $NomArbre = null;

    #[ORM\Column(length: 255)]
    private ?string $LienImage = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomArbre(): ?string
    {
        return $this->NomArbre;
    }

    public function setNomArbre(string $NomArbre): static
    {
        $this->NomArbre = $NomArbre;

        return $this;
    }

    public function getLienImage(): ?string
    {
        return $this->LienImage;
    }

    public function setLienImage(string $LienImage): static
    {
        $this->LienImage = $LienImage;

        return $this;
    }
}
