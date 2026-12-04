<?php

namespace App\Entity;

use App\Repository\TPlanningDetRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TPlanningDetRepository::class)]
#[ORM\Table(name: 't_planning_det')]
class TPlanningDet
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id', type: 'integer', nullable: false, unique: true)]
    private ?int $id = null;

    #[ORM\Column(name: 'jour', type: 'smallint', nullable: false)]
    private ?int $jour = null;

    #[ORM\Column(name: 'mois', type: 'smallint', nullable: false)]
    private ?int $mois = null;

    #[ORM\Column(name: 'annee', type: 'smallint', nullable: false)]
    private ?int $annee = null;

    #[ORM\Column(name: 'p1_prevu', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $p1Prevu = null;

    #[ORM\Column(name: 'p2_prevu', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $p2Prevu = null;

    #[ORM\Column(name: 'p3_prevu', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $p3Prevu = null;

    #[ORM\Column(name: 'p4_prevu', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $p4Prevu = null;

    #[ORM\Column(name: 'nature_journee', type: 'string', length: 20, nullable: true)]
    private ?string $natureJournee = null;

    #[ORM\Column(name: 'absence', type: 'boolean', nullable: false)]
    private ?bool $absence = null;

    #[ORM\Column(name: 'motif', type: 'string', length: 255, nullable: true)]
    private ?string $motif = null;

    #[ORM\ManyToOne(targetEntity: TPlanning::class)]
    #[ORM\JoinColumn(
        name: 't_planning_id',
        referencedColumnName: 'id',
        nullable: false
    )]
    private ?TPlanning $tPlanningId = null;

    #[ORM\ManyToOne(targetEntity: PPlanningDet::class)]
    #[ORM\JoinColumn(
        name: 'p_planning_det_id',
        referencedColumnName: 'id',
        nullable: true
    )]
    private ?PPlanningDet $pPlanningDetId = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $value): self
    {
        $this->id = $value;

        return $this;
    }

    public function getJour(): ?int
    {
        return $this->jour;
    }

    public function setJour(?int $value): self
    {
        $this->jour = $value;

        return $this;
    }

    public function getMois(): ?int
    {
        return $this->mois;
    }

    public function setMois(?int $value): self
    {
        $this->mois = $value;

        return $this;
    }

    public function getAnnee(): ?int
    {
        return $this->annee;
    }

    public function setAnnee(?int $value): self
    {
        $this->annee = $value;

        return $this;
    }

    public function getP1Prevu(): ?\DateTimeImmutable
    {
        return $this->p1Prevu;
    }

    public function setP1Prevu(?\DateTimeImmutable $value): self
    {
        $this->p1Prevu = $value;

        return $this;
    }

    public function getP2Prevu(): ?\DateTimeImmutable
    {
        return $this->p2Prevu;
    }

    public function setP2Prevu(?\DateTimeImmutable $value): self
    {
        $this->p2Prevu = $value;

        return $this;
    }

    public function getP3Prevu(): ?\DateTimeImmutable
    {
        return $this->p3Prevu;
    }

    public function setP3Prevu(?\DateTimeImmutable $value): self
    {
        $this->p3Prevu = $value;

        return $this;
    }

    public function getP4Prevu(): ?\DateTimeImmutable
    {
        return $this->p4Prevu;
    }

    public function setP4Prevu(?\DateTimeImmutable $value): self
    {
        $this->p4Prevu = $value;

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

    public function getAbsence(): ?bool
    {
        return $this->absence;
    }

    public function setAbsence(?bool $value): self
    {
        $this->absence = $value;

        return $this;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(?string $value): self
    {
        $this->motif = $value;

        return $this;
    }

    public function getTPlanningId(): ?TPlanning
    {
        return $this->tPlanningId;
    }

    public function setTPlanningId(?TPlanning $value): self
    {
        $this->tPlanningId = $value;

        return $this;
    }

    public function getPPlanningDetId(): ?PPlanningDet
    {
        return $this->pPlanningDetId;
    }

    public function setPPlanningDetId(?PPlanningDet $value): self
    {
        $this->pPlanningDetId = $value;

        return $this;
    }
}