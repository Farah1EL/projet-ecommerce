<?php

namespace App\Controller;

use App\Entity\LignePanier;
use App\Entity\Panier;
use App\Panier\GestionnairePanier;
use App\Panier\InterfacePanier;
use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PanierController extends AbstractController
{
    #[Route('/panier', name: 'app_panier')]
    public function afficher(#[Autowire(service: 'App\Panier\PanierSession')] InterfacePanier $strategiePanier): Response
    {
        $gestionnaire = new GestionnairePanier();
        $panier = $gestionnaire->traiterPanier(new Panier(), $strategiePanier);
        return $this->render('panier/index.html.twig', ['panier' => $panier]);
    }

    #[Route('/panier/ajouter/{id}', name: 'app_panier_ajouter', methods: ['POST'])]
    public function ajouter(int $id, Request $request, ProduitRepository $produitRepository, #[Autowire(service: 'App\Panier\PanierSession')] InterfacePanier $strategiePanier): Response
    {
        $produit = $produitRepository->find($id);
        $quantite = $request->request->getInt('quantite', 1);

        $lignePanier = new LignePanier();
        $lignePanier->setProduit($produit);
        $lignePanier->setPrix($produit->getPrixVente());
        $lignePanier->setQuantite($quantite);

        $gestionnaire = new GestionnairePanier();
        $panier = new Panier();
        $gestionnaire->traiterPanier($panier, $strategiePanier);
        $strategiePanier->ajouterArticle($lignePanier, $panier);

        return $this->redirectToRoute('app_panier');
    }
}
