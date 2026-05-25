<?php

namespace App\Entity;

use App\Repository\PanierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PanierRepository::class)]
class Panier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateCreation = null;

    #[ORM\OneToMany(targetEntity: LignePanier::class, mappedBy: 'panier', orphanRemoval: true)]
    private Collection $lignesPanier;

    public function __construct()
    {
        $this->lignesPanier = new ArrayCollection();
        $this->dateCreation = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getDateCreation(): ?\DateTimeImmutable { return $this->dateCreation; }
    public function setDateCreation(\DateTimeImmutable $dateCreation): static { $this->dateCreation = $dateCreation; return $this; }
    public function getLignesPanier(): Collection { return $this->lignesPanier; }

    public function ajouterLignePanier(LignePanier $lignePanier): static
    {
        if (!$this->lignesPanier->contains($lignePanier)) {
            $this->lignesPanier->add($lignePanier);
            $lignePanier->setPanier($this);
        }
        return $this;
    }

    public function retirerLignePanier(LignePanier $lignePanier): static
    {
        if ($this->lignesPanier->removeElement($lignePanier) && $lignePanier->getPanier() === $this) {
            $lignePanier->setPanier(null);
        }
        return $this;
    }

    public function calculerTotal(): float
    {
        $total = 0;
        foreach ($this->lignesPanier as $ligne) {
            $total += $ligne->getPrix() * $ligne->getQuantite();
        }
        return $total;
    }
}
