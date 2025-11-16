<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name:"Approvments")]
class Approvments
{
    #[ORM\Id]
    #[ORM\Column(type:"string", length:36)]
    private string $Approve_id;

    #[ORM\Column(type:"boolean")]
    private bool $Approved = false;

    #[ORM\Column(length:255, nullable:true)]
    private ?string $Reason;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name:"Comment_id", referencedColumnName:"Comment_id")]
    private Comment $comment;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name:"Challenge_id", referencedColumnName:"Challenge_id")]
    private Challenge $challenge;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name:"Admin_id", referencedColumnName:"Admin_id")]
    private Admin $admin;
}
