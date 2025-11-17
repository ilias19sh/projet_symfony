<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity]
#[ORM\Table(name: "User")]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $User_id;

    #[ORM\Column(length: 30)]
    private string $FirstName;

    #[ORM\Column(length: 30)]
    private string $LastName;

    #[ORM\Column(length: 100, unique: true)]
    private string $Email;

    #[ORM\Column]
    private int $Score = 0;

    #[ORM\Column(length: 255)]
    private string $Password;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $CreationDate;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Avatar = null;

    // new roles column for Symfony security
    #[ORM\Column(type: 'json')]
    private array $roles = [];

    // a non-persisted plain password used by the registration form
    private ?string $plainPassword = null;

    public function getUserIdentifier(): string
    {
        return $this->Email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        if (!in_array('ROLE_USER', $roles, true)) {
            $roles[] = 'ROLE_USER';
        }

        return array_unique($roles);
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    public function getPassword(): string
    {
        return $this->Password;
    }

    public function setPassword(string $password): self
    {
        $this->Password = $password;

        return $this;
    }

    public function eraseCredentials(): void
    {
        $this->plainPassword = null;
    }

    // getters/setters for other fields (minimal set used by forms/controllers)
    public function getEmail(): string
    {
        return $this->Email;
    }

    public function setEmail(string $email): self
    {
        $this->Email = $email;

        return $this;
    }

    public function getFirstName(): string
    {
        return $this->FirstName;
    }

    public function setFirstName(string $firstName): self
    {
        $this->FirstName = $firstName;

        return $this;
    }

    public function getLastName(): string
    {
        return $this->LastName;
    }

    public function setLastName(string $lastName): self
    {
        $this->LastName = $lastName;

        return $this;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(?string $plainPassword): self
    {
        $this->plainPassword = $plainPassword;

        return $this;
    }
}
