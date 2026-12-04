<?php

namespace App\Entity;

use App\Repository\PPlanningCabRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PPlanningCabRepository::class)]
#[ORM\Table(name: 'p_planning_cab')]
class PPlanningCab
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id', type: 'integer', nullable: false, unique: true)]
    private ?int $id = null;

    #[ORM\Column(name: 'code', type: 'string', length: 50, nullable: false)]
    private ?string $code = null;

    #[ORM\Column(name: 'periode', type: 'string', length: 255, nullable: true)]
    private ?string $periode = null;

    #[ORM\Column(name: 'version', type: 'string', length: 20, nullable: true)]
    private ?string $version = null;

    #[ORM\Column(name: 'poste', type: 'string', length: 255, nullable: true)]
    private ?string $poste = null;

    #[ORM\Column(name: 'type', type: 'string', length: 255, nullable: false)]
    private ?string $type = null;

    #[ORM\Column(name: 'date_creation', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateCreation = null;

    #[ORM\Column(name: 'cree_par', type: 'integer', nullable: true)]
    private ?int $creePar = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $value): self
    {
        $this->id = $value;

        return $this;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $value): self
    {
        $this->code = $value;

        return $this;
    }

    public function getPeriode(): ?string
    {
        return $this->periode;
    }

    public function setPeriode(?string $value): self
    {
        $this->periode = $value;

        return $this;
    }

    public function getVersion(): ?string
    {
        return $this->version;
    }

    public function setVersion(?string $value): self
    {
        $this->version = $value;

        return $this;
    }

    public function getPoste(): ?string
    {
        return $this->poste;
    }

    public function setPoste(?string $value): self
    {
        $this->poste = $value;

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
}