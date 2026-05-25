<?php

namespace App\Panier;

use App\Entity\LignePanier;
use App\Entity\Panier;

interface InterfacePanier
{
    public function ajouterArticle(LignePanier $ligne, Panier $panier): Panier;
    public function supprimerArticle(LignePanier $ligne, Panier $panier): Panier;
    public function recupererPanier(string $identifiant): Panier;
    public function viderPanier(string $identifiant): void;
}
