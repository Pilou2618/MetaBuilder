<?php

namespace App\Entity;

use App\Repository\ItemRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ItemRepository::class)]
class Item
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $NomItem = null;

    #[ORM\Column(length: 255)]
    private ?string $LienImage = null;

    #[ORM\Column(length: 255)]
    private ?string $Passif = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomItem(): ?string
    {
        return $this->NomItem;
    }

    public function setNomItem(string $NomItem): static
    {
        $this->NomItem = $NomItem;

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

    public function getPassif(): ?string
    {
        return $this->Passif;
    }

    public function setPassif(string $Passif): static
    {
        $this->Passif = $Passif;

        return $this;
    }
}
