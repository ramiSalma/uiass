<?php

namespace App\Entity;

use App\Repository\TPlanningRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TPlanningRepository::class)]
#[ORM\Table(name: 't_planning')]
class TPlanning
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id', type: 'integer', nullable: false, unique: true)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Lcontract::class)]
    #[ORM\JoinColumn(name: 'lcontract_id', referencedColumnName: 'id')]
    private ?Lcontract $lcontract = null;

    #[ORM\Column(name: 'date_debut', type: 'date_immutable', nullable: false)]
    private ?\DateTimeImmutable $dateDebut = null;

    #[ORM\Column(name: 'date_fin', type: 'date_immutable', nullable: false)]
    private ?\DateTimeImmutable $dateFin = null;

    #[ORM\Column(name: 'date_creation', type: 'datetime_immutable', nullable: false)]
    private ?\DateTimeImmutable $dateCreation = null;

    #[ORM\Column(name: 'cree_par', type: 'integer', nullable: false)]
    private ?int $creePar = null;

    #[ORM\ManyToOne(targetEntity: PPlanningCab::class)]
    #[ORM\JoinColumn(
        name: 'planning_cab_id',
        referencedColumnName: 'id',
        nullable: true
    )]
    private ?PPlanningCab $planningCabId = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $value): self
    {
        $this->id = $value;

        return $this;
    }

    public function getLcontract(): ?Lcontract
    {
        return $this->lcontract;
    }

    public function setLcontract(?Lcontract $lcontract): self
    {
        $this->lcontract = $lcontract;

        return $this;
    }


    public function getDateDebut(): ?\DateTimeImmutable
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?\DateTimeImmutable $value): self
    {
        $this->dateDebut = $value;

        return $this;
    }

    public function getDateFin(): ?\DateTimeImmutable
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeImmutable $value): self
    {
        $this->dateFin = $value;

        return $this;
    }

    public function getDateCreation(): ?\DateTimeImmutable
    {
        return $this->dateCreation;
    }

    public function setDateCreation(?\DateTimeImmutable $value): self
    {
        $this->dateCreation = $value;

        return $this;
    }

    public function getCreePar(): ?int
    {
        return $this->creePar;
    }

    public function setCreePar(?int $value): self
    {
        $this->creePar = $value;

        return $this;
    }

    public function getPlanningCabId(): ?PPlanningCab
    {
        return $this->planningCabId;
    }

    public function setPlanningCabId(?PPlanningCab $value): self
    {
        $this->planningCabId = $value;

        return $this;
    }
}
