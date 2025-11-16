<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name:"Quotation")]
class Quotation
{
    #[ORM\Id]
    #[ORM\Column(type:"string", length:36)]
    private string $Quotation_id;

    #[ORM\Column(length:100)]
    private string $Autor;

    #[ORM\Column(type:"text")]
    private string $Content;
}
