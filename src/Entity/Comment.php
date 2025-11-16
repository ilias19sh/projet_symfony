<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name:"Comment")]
class Comment
{
    #[ORM\Id]
    #[ORM\Column(type:"string", length:36)]
    private string $Comment_id;

    #[ORM\Column(type:"datetime")]
    private \DateTimeInterface $Date;

    #[ORM\Column(type:"text")]
    private string $Content;

    #[ORM\Column(length:30)]
    private string $Status;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name:"User_id", referencedColumnName:"User_id")]
    private User $user;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name:"Challenge_id", referencedColumnName:"Challenge_id")]
    private Challenge $challenge;
}
