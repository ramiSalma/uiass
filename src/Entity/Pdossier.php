<?php

namespace App\Entity;

use App\Repository\PdossierRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: PdossierRepository::class)]
#[ORM\Table(name: 'pdossier')]
class Pdossier
{
    #[ORM\Id]
    #[ORM\Column(name: 'id', type: 'integer', nullable: false, unique: true)]
    private ?int $id = null;

    #[ORM\OneToMany(mappedBy: 'dossierId', targetEntity: Lcontract::class)]
    private Collection $contracts;

    public function __construct()
    {
        $this->contracts = new ArrayCollection();
    }

    #[ORM\Column(name: 'designation', type: 'string', length: 150, nullable: false)]
    private ?string $designation = null;

    #[ORM\Column(name: 'abreviation', type: 'string', length: 150, nullable: false)]
    private ?string $abreviation = null;

    #[ORM\Column(name: 'code', type: 'string', length: 150, nullable: false)]
    private ?string $code = null;

    #[ORM\Column(name: 'active', type: 'boolean', nullable: true)]
    private ?bool $active = null;

    #[ORM\Column(name: 'groupement', type: 'string', length: 255, nullable: true)]
    private ?string $groupement = null;

    #[ORM\Column(name: 'dossier_ugouv_id', type: 'integer', nullable: true)]
    private ?int $dossierUgouvId = null;

    #[ORM\Column(name: 'abreviation2', type: 'string', length: 255, nullable: true)]
    private ?string $abreviation2 = null;

    #[ORM\Column(name: 'abreviation_ugouv', type: 'string', length: 255, nullable: true)]
    private ?string $abreviationUgouv = null;

    #[ORM\Column(name: 'fcy0', type: 'string', length: 255, nullable: true)]
    private ?string $fcy0 = null;

    #[ORM\Column(name: 'cpy0', type: 'string', length: 255, nullable: true)]
    private ?string $cpy0 = null;

    #[ORM\Column(name: 'partenaire_id', type: 'integer', nullable: true)]
    private ?int $partenaireId = null;

    #[ORM\Column(name: 'affiliation', type: 'string', length: 255, nullable: true)]
    private ?string $affiliation = null;

    #[ORM\Column(name: 'statut_cimr', type: 'string', length: 255, nullable: true)]
    private ?string $statutCimr = null;

    #[ORM\Column(name: 'image', type: 'string', length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(name: 'adresse', type: 'string', length: 255, nullable: true)]
    private ?string $adresse = null;

    #[ORM\Column(name: 'ice', type: 'string', length: 255, nullable: true)]
    private ?string $ice = null;

    #[ORM\Column(name: 'num_if', type: 'string', length: 255, nullable: true)]
    private ?string $numIf = null;

    #[ORM\Column(name: 'fcy_id', type: 'integer', nullable: true)]
    private ?int $fcyId = null;

    #[ORM\Column(name: 'das', type: 'string', length: 255, nullable: true)]
    private ?string $das = null;

    #[ORM\Column(name: 'fax', type: 'string', length: 255, nullable: true)]
    private ?string $fax = null;

    #[ORM\Column(name: 'telephone', type: 'string', length: 255, nullable: true)]
    private ?string $telephone = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContracts(): Collection
    {
        return $this->contracts;
    }

    public function setId(?int $value): self
    {
        $this->id = $value;

        return $this;
    }

    public function getDesignation(): ?string
    {
        return $this->designation;
    }

    public function setDesignation(?string $value): self
    {
        $this->designation = $value;

        return $this;
    }

    public function getAbreviation(): ?string
    {
        return $this->abreviation;
    }

    public function setAbreviation(?string $value): self
    {
        $this->abreviation = $value;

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

    public function getActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(?bool $value): self
    {
        $this->active = $value;

        return $this;
    }

    public function getGroupement(): ?string
    {
        return $this->groupement;
    }

    public function setGroupement(?string $value): self
    {
        $this->groupement = $value;

        return $this;
    }

    public function getDossierUgouvId(): ?int
    {
        return $this->dossierUgouvId;
    }

    public function setDossierUgouvId(?int $value): self
    {
        $this->dossierUgouvId = $value;

        return $this;
    }

    public function getAbreviation2(): ?string
    {
        return $this->abreviation2;
    }

    public function setAbreviation2(?string $value): self
    {
        $this->abreviation2 = $value;

        return $this;
    }

    public function getAbreviationUgouv(): ?string
    {
        return $this->abreviationUgouv;
    }

    public function setAbreviationUgouv(?string $value): self
    {
        $this->abreviationUgouv = $value;

        return $this;
    }

    public function getFcy0(): ?string
    {
        return $this->fcy0;
    }

    public function setFcy0(?string $value): self
    {
        $this->fcy0 = $value;

        return $this;
    }

    public function getCpy0(): ?string
    {
        return $this->cpy0;
    }

    public function setCpy0(?string $value): self
    {
        $this->cpy0 = $value;

        return $this;
    }

    public function getPartenaireId(): ?int
    {
        return $this->partenaireId;
    }

    public function setPartenaireId(?int $value): self
    {
        $this->partenaireId = $value;

        return $this;
    }

    public function getAffiliation(): ?string
    {
        return $this->affiliation;
    }

    public function setAffiliation(?string $value): self
    {
        $this->affiliation = $value;

        return $this;
    }

    public function getStatutCimr(): ?string
    {
        return $this->statutCimr;
    }

    public function setStatutCimr(?string $value): self
    {
        $this->statutCimr = $value;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $value): self
    {
        $this->image = $value;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $value): self
    {
        $this->adresse = $value;

        return $this;
    }

    public function getIce(): ?string
    {
        return $this->ice;
    }

    public function setIce(?string $value): self
    {
        $this->ice = $value;

        return $this;
    }

    public function getNumIf(): ?string
    {
        return $this->numIf;
    }

    public function setNumIf(?string $value): self
    {
        $this->numIf = $value;

        return $this;
    }

    public function getFcyId(): ?int
    {
        return $this->fcyId;
    }

    public function setFcyId(?int $value): self
    {
        $this->fcyId = $value;

        return $this;
    }

    public function getDas(): ?string
    {
        return $this->das;
    }

    public function setDas(?string $value): self
    {
        $this->das = $value;

        return $this;
    }

    public function getFax(): ?string
    {
        return $this->fax;
    }

    public function setFax(?string $value): self
    {
        $this->fax = $value;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $value): self
    {
        $this->telephone = $value;

        return $this;
    }
}
