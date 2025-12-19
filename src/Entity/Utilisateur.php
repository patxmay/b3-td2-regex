<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $login = null;

    /*
     * Methode 1
     */
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le login est obligatoire.")]
    #[Assert\Regex(
        pattern: "/^[A-Za-z]+$/",
        message: "Le login ne doit contenir que des lettres sans chiffres."
        )]
    
    /*
     * Methode 2
     */
    #[ORM\Column]
    #[Assert\Regex(
        pattern: "/[0-9]/",
        match: false,
        message: "Votre nom ne peut pas contenir de chiffre."
        )]
        
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(string $login): static
    {
        $this->login = $login;

        return $this;
    }
}
