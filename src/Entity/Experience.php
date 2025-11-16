<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name:"Experience")]
class Experience
{
    #[ORM\Id]
    #[ORM\Column(type:"string", length:36)]
    private string $Experience_id;

    #[ORM\Column(type:"datetime")]
    private \DateTimeInterface $Date;

    #[ORM\Column]
    private bool $NeedHelp = false;

    #[ORM\Column(length:255)]
    private string $Status;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name:"User_id", referencedColumnName:"User_id")]
    private User $user;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name:"Challenge_id", referencedColumnName:"Challenge_id")]
    private Challenge $challenge;
}
