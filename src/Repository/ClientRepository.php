<?php

namespace App\Repository;

use App\Entity\Client;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<Client>
 */
class ClientRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Client::class);
    }

    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $nouveauMotDePasseHash): void
    {
        if (!$user instanceof Client) {
            throw new UnsupportedUserException(sprintf('Les instances de "%s" ne sont pas supportees.', $user::class));
        }

        $user->setMotDePasse($nouveauMotDePasseHash);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }
}
