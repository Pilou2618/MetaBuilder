<?php

namespace App\Entity;

use App\Repository\RuneRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RuneRepository::class)]
class Rune
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $NomRune = null;

    #[ORM\Column(length: 255)]
    private ?string $Description = null;

    #[ORM\Column(length: 255)]
    private ?string $LineImage = null;

    #[ORM\Column(length: 255)]
    private ?string $Palier = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?ArbreRune $IdArbre = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomRune(): ?string
    {
        return $this->NomRune;
    }

    public function setNomRune(string $NomRune): static
    {
        $this->NomRune = $NomRune;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->Description;
    }

    public function setDescription(string $Description): static
    {
        $this->Description = $Description;

        return $this;
    }

    public function getLineImage(): ?string
    {
        return $this->LineImage;
    }

    public function setLineImage(string $LineImage): static
    {
        $this->LineImage = $LineImage;

        return $this;
    }

    public function getPalier(): ?string
    {
        return $this->Palier;
    }

    public function setPalier(string $Palier): static
    {
        $this->Palier = $Palier;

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
}
