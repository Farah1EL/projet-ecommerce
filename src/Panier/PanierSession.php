<?php

namespace App\Panier;

use App\Entity\LignePanier;
use App\Entity\Panier;
use Symfony\Component\HttpFoundation\RequestStack;

class PanierSession implements InterfacePanier
{
    public function __construct(private RequestStack $pileRequetes) {}

    private function recupererSession()
    {
        return $this->pileRequetes->getSession();
    }

    public function ajouterArticle(LignePanier $ligne, Panier $panier): Panier
    {
        $lignes = $this->recupererSession()->get('panier', []);
        $idProduit = $ligne->getProduit()->getId();

        if (isset($lignes[$idProduit])) {
            $lignes[$idProduit]['quantite'] += $ligne->getQuantite();
        } else {
            $lignes[$idProduit] = [
                'id_produit' => $idProduit,
                'libelle' => $ligne->getProduit()->getLibelle(),
                'prix' => $ligne->getPrix(),
                'quantite' => $ligne->getQuantite(),
            ];
        }

        $this->recupererSession()->set('panier', $lignes);
        return $panier;
    }

    public function supprimerArticle(LignePanier $ligne, Panier $panier): Panier
    {
        $lignes = $this->recupererSession()->get('panier', []);
        unset($lignes[$ligne->getProduit()->getId()]);
        $this->recupererSession()->set('panier', $lignes);
        return $panier;
    }

    public function recupererPanier(string $identifiant): Panier
    {
        $panier = new Panier();
        $lignes = $this->recupererSession()->get('panier', []);

        foreach ($lignes as $element) {
            $ligne = new LignePanier();
            $ligne->setPrix($element['prix']);
            $ligne->setQuantite($element['quantite']);
            $ligne->setLibelle($element['libelle']);
            $panier->ajouterLignePanier($ligne);
        }

        return $panier;
    }

    public function viderPanier(string $identifiant): void
    {
        $this->recupererSession()->remove('panier');
    }
}
