<?php

namespace App\Panier;

use App\Entity\LignePanier;
use App\Entity\Panier;

class PanierApi implements InterfacePanier
{
    public function ajouterArticle(LignePanier $ligne, Panier $panier): Panier
    {
        dd('PanierApi::ajouterArticle', $ligne, $panier);
    }

    public function supprimerArticle(LignePanier $ligne, Panier $panier): Panier
    {
        dd('PanierApi::supprimerArticle', $ligne, $panier);
    }

    public function recupererPanier(string $identifiant): Panier
    {
        dd('PanierApi::recupererPanier', $identifiant);
    }

    public function viderPanier(string $identifiant): void
    {
        dd('PanierApi::viderPanier', $identifiant);
    }
}
