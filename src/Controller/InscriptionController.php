<?php

namespace App\Controller;

use App\Entity\Client;
use App\Form\FormulaireInscriptionType;
use App\Service\ServiceInscription;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InscriptionController extends AbstractController
{
    #[Route('/inscription', name: 'app_inscription')]
    public function inscrire(Request $request, ServiceInscription $serviceInscription, Security $security): Response
    {
        $client = new Client();
        $formulaire = $this->createForm(FormulaireInscriptionType::class, $client);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            $serviceInscription->inscrire($client, $formulaire->get('motDePasseClair')->getData());
            return $security->login($client, 'form_login', 'main');
        }

        return $this->render('inscription/register.html.twig', ['formulaireInscription' => $formulaire]);
    }
}
