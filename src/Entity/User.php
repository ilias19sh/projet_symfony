<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name:"User")]
class User
{
    #[ORM\Id]
    #[ORM\Column(type:"string", length:36)]
    private string $User_id;

    #[ORM\Column(length:30)]
    private string $FirstName;

    #[ORM\Column(length:30)]
    private string $LastName;

    #[ORM\Column(length:100, unique:true)]
    private string $Email;

    #[ORM\Column]
    private int $Score = 0;

    #[ORM\Column(length:255)]
    private string $Password;

    #[ORM\Column(type: "date")]
    private \DateTimeInterface $CreationDate;

    #[ORM\Column(length:255, nullable:true)]
    private ?string $Avatar = null;
}
