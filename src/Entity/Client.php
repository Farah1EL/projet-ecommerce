<?php

namespace App\Entity;

use App\Repository\ClientRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: ClientRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_COURRIEL', fields: ['courriel'])]
#[UniqueEntity(fields: ['courriel'], message: 'Un compte existe déjà avec cet email')]
class Client implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $courriel = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $motDePasse = null;

    public function getId(): ?int { return $this->id; }
    public function getCourriel(): ?string { return $this->courriel; }
    public function setCourriel(string $courriel): static { $this->courriel = $courriel; return $this; }
    public function getUserIdentifier(): string { return (string) $this->courriel; }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function setRoles(array $roles): static { $this->roles = $roles; return $this; }
    public function getPassword(): ?string { return $this->motDePasse; }
    public function setMotDePasse(string $motDePasse): static { $this->motDePasse = $motDePasse; return $this; }

    public function __serialize(): array
{
    $data = (array) $this;
    $data["\0".self::class."\0motDePasse"] = hash('crc32c', $this->motDePasse);
    return $data;
}

public function eraseCredentials(): void
{
    // clear temporary sensitive data here if needed
}

}
