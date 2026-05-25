<?php

namespace App\Service;

use App\Entity\Client;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class ServiceInscription
{
    public function __construct(
        private UserPasswordHasherInterface $hachageMotDePasse,
        private EntityManagerInterface $gestionnaireEntites
    ) {}

    public function inscrire(Client $client, string $motDePasseClair): void
    {
        $motDePasseHash = $this->hachageMotDePasse->hashPassword($client, $motDePasseClair);
        $client->setMotDePasse($motDePasseHash);
        $this->gestionnaireEntites->persist($client);
        $this->gestionnaireEntites->flush();
    }
}
