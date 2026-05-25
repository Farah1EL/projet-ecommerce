<?php

namespace App\Controller;

use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProduitController extends AbstractController
{
    #[Route('/produits', name: 'app_produit')]
    public function liste(ProduitRepository $produitRepository): Response
    {
        $produits = $produitRepository->findAll();
        return $this->render('produit/index.html.twig', ['produits' => $produits]);
    }

    #[Route('/produit/{id}', name: 'app_produit_details')]
    public function details(int $id, ProduitRepository $produitRepository): Response
    {
        $produit = $produitRepository->find($id);
        return $this->render('produit/show.html.twig', ['produit' => $produit]);
    }
}
