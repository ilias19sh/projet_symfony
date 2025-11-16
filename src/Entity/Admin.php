<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name:"Admin")]
class Admin
{
    #[ORM\Id]
    #[ORM\Column(type:"string", length:36)]
    private string $Admin_id;

    #[ORM\Column(length:30)]
    private string $FirstName;

    #[ORM\Column(length:30)]
    private string $LastName;

    #[ORM\Column(length:100)]
    private string $Email;

    #[ORM\Column(length:255)]
    private string $Password;

    // Getters/Setters ...
}
