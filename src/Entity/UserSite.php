<?php

namespace App\Entity;

use App\Repository\UserSiteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserSiteRepository::class)]
#[ORM\Table(name: 'user_site')]
class UserSite
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id', type: 'integer', nullable: false, unique: true)]
    private ?int $id = null;

    #[ORM\Column(name: 'user_id', type: 'integer', nullable: false)]
    private ?int $userId = null;

    #[ORM\ManyToOne(targetEntity: Pdossier::class)]
    #[ORM\JoinColumn(
        name: 'dossier_id',
        referencedColumnName: 'id',
        nullable: false
    )]
    private ?Pdossier $dossierId = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $value): self
    {
        $this->id = $value;

        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $value): self
    {
        $this->userId = $value;

        return $this;
    }

    public function getDossierId(): ?Pdossier
    {
        return $this->dossierId;
    }

    public function setDossierId(?Pdossier $value): self
    {
        $this->dossierId = $value;

        return $this;
    }
}