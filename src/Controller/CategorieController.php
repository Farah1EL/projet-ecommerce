<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CategorieController extends AbstractController
{
    #[Route('/categories', name: 'app_categorie')]
    public function liste(CategorieRepository $categorieRepository): Response
    {
        $categories = $categorieRepository->findAll();
        return $this->render('categorie/index.html.twig', ['categories' => $categories]);
    }

    #[Route('/categorie/{id}', name: 'app_categorie_details')]
    public function details(int $id, CategorieRepository $categorieRepository, ProduitRepository $produitRepository): Response
    {
        $categorie = $categorieRepository->find($id);
        $produits = $produitRepository->findBy(['categorie' => $categorie]);
        return $this->render('categorie/show.html.twig', ['categorie' => $categorie, 'produits' => $produits]);
    }
}
