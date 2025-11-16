<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name:"Challenge")]
class Challenge
{
    #[ORM\Id]
    #[ORM\Column(type:"string", length:36)]
    private string $Challenge_id;

    #[ORM\Column(length:30)]
    private string $Name;

    #[ORM\Column(type:"text")]
    private string $Description;

    #[ORM\Column(type:"date")]
    private \DateTimeInterface $CreationDate;

    #[ORM\Column(length:100)]
    private string $Type;

    #[ORM\Column]
    private int $Score = 0;

    #[ORM\Column(length:30)]
    private string $Status;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name:"Quotation_id", referencedColumnName:"Quotation_id")]
    private ?Quotation $quotation = null;
}
