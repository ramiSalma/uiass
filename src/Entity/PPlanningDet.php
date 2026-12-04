<?php

namespace App\Entity;

use App\Repository\PPlanningDetRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PPlanningDetRepository::class)]
#[ORM\Table(name: 'p_planning_det')]
class PPlanningDet
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id', type: 'integer', nullable: false, unique: true)]
    private ?int $id = null;

    #[ORM\Column(name: 'p1', type: 'time_immutable', nullable: true)]
    private ?\DateTimeImmutable $p1 = null;

    #[ORM\Column(name: 'p2', type: 'time_immutable', nullable: true)]
    private ?\DateTimeImmutable $p2 = null;

    #[ORM\Column(name: 'p3', type: 'time_immutable', nullable: true)]
    private ?\DateTimeImmutable $p3 = null;

    #[ORM\Column(name: 'p4', type: 'time_immutable', nullable: true)]
    private ?\DateTimeImmutable $p4 = null;

    #[ORM\Column(name: 'type', type: 'string', length: 1, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(name: 'lundi', type: 'boolean', nullable: false)]
    private ?bool $lundi = null;

    #[ORM\Column(name: 'mardi', type: 'boolean', nullable: false)]
    private ?bool $mardi = null;

    #[ORM\Column(name: 'mercredi', type: 'boolean', nullable: false)]
    private ?bool $mercredi = null;

    #[ORM\Column(name: 'jeudi', type: 'boolean', nullable: false)]
    private ?bool $jeudi = null;

    #[ORM\Column(name: 'vendredi', type: 'boolean', nullable: false)]
    private ?bool $vendredi = null;

    #[ORM\Column(name: 'samedi', type: 'boolean', nullable: false)]
    private ?bool $samedi = null;

    #[ORM\Column(name: 'dimanche', type: 'boolean', nullable: false)]
    private ?bool $dimanche = null;

    #[ORM\Column(name: 'nature_journee', type: 'string', length: 20, nullable: true)]
    private ?string $natureJournee = null;

    #[ORM\ManyToOne(targetEntity: PPlanningCab::class)]
    #[ORM\JoinColumn(
        name: 'planning_cab_id',
        referencedColumnName: 'id',
        nullable: false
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

    public function getP1(): ?\DateTimeImmutable
    {
        return $this->p1;
    }

    public function setP1(?\DateTimeImmutable $value): self
    {
        $this->p1 = $value;

        return $this;
    }

    public function getP2(): ?\DateTimeImmutable
    {
        return $this->p2;
    }

    public function setP2(?\DateTimeImmutable $value): self
    {
        $this->p2 = $value;

        return $this;
    }

    public function getP3(): ?\DateTimeImmutable
    {
        return $this->p3;
    }

    public function setP3(?\DateTimeImmutable $value): self
    {
        $this->p3 = $value;

        return $this;
    }

    public function getP4(): ?\DateTimeImmutable
    {
        return $this->p4;
    }

    public function setP4(?\DateTimeImmutable $value): self
    {
        $this->p4 = $value;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $value): self
    {
        $this->type = $value;

        return $this;
    }

    public function getLundi(): ?bool
    {
        return $this->lundi;
    }

    public function setLundi(?bool $value): self
    {
        $this->lundi = $value;

        return $this;
    }

    public function getMardi(): ?bool
    {
        return $this->mardi;
    }

    public function setMardi(?bool $value): self
    {
        $this->mardi = $value;

        return $this;
    }

    public function getMercredi(): ?bool
    {
        return $this->mercredi;
    }

    public function setMercredi(?bool $value): self
    {
        $this->mercredi = $value;

        return $this;
    }

    public function getJeudi(): ?bool
    {
        return $this->jeudi;
    }

    public function setJeudi(?bool $value): self
    {
        $this->jeudi = $value;

        return $this;
    }

    public function getVendredi(): ?bool
    {
        return $this->vendredi;
    }

    public function setVendredi(?bool $value): self
    {
        $this->vendredi = $value;

        return $this;
    }

    public function getSamedi(): ?bool
    {
        return $this->samedi;
    }

    public function setSamedi(?bool $value): self
    {
        $this->samedi = $value;

        return $this;
    }

    public function getDimanche(): ?bool
    {
        return $this->dimanche;
    }

    public function setDimanche(?bool $value): self
    {
        $this->dimanche = $value;

        return $this;
    }

    public function getNatureJournee(): ?string
    {
        return $this->natureJournee;
    }

    public function setNatureJournee(?string $value): self
    {
        $this->natureJournee = $value;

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