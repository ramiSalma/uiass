<?php

namespace App\Entity;

use App\Repository\LcontractRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LcontractRepository::class)]
#[ORM\Table(name: 'lcontract')]
class Lcontract
{
    #[ORM\Id]
    #[ORM\Column(name: 'id', type: 'integer', nullable: false, unique: true)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Pemploye::class, inversedBy: 'contracts')]
    #[ORM\JoinColumn(
        name: 'employe_id',
        referencedColumnName: 'id',
        nullable: true
    )]
    private ?Pemploye $employeId = null;

    #[ORM\ManyToOne(targetEntity: Pdossier::class, inversedBy: 'contracts')]
    #[ORM\JoinColumn(
        name: 'dossier_id',
        referencedColumnName: 'id',
        nullable: true
    )]
    private ?Pdossier $dossierId = null;

    #[ORM\Column(name: 'code', type: 'string', length: 50, nullable: true)]
    private ?string $code = null;

    #[ORM\Column(name: 'date_debut', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateDebut = null;

    #[ORM\Column(name: 'date_fin', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateFin = null;

    #[ORM\Column(name: 'date_sortie', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateSortie = null;

    #[ORM\Column(name: 'active', type: 'integer', nullable: true)]
    private ?int $active = null;

    #[ORM\Column(name: 'pnature_contract_id', type: 'integer', nullable: true)]
    private ?int $pnatureContractId = null;

    #[ORM\Column(name: 'motif_sortie', type: 'string', length: 50, nullable: true)]
    private ?string $motifSortie = null;

    #[ORM\Column(name: 'date_anciennete', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateAnciennete = null;

    #[ORM\Column(name: 'bareme_id', type: 'integer', nullable: true)]
    private ?int $baremeId = null;

    #[ORM\Column(name: 'prise_en_charge', type: 'integer', nullable: true)]
    private ?int $priseEnCharge = null;

    #[ORM\Column(name: 'fonction_id', type: 'integer', nullable: true)]
    private ?int $fonctionId = null;

    #[ORM\Column(name: 'salairegrille', type: 'string', length: 255, nullable: true)]
    private ?string $salairegrille = null;

    #[ORM\Column(name: 'salaireaffecte', type: 'string', length: 255, nullable: true)]
    private ?string $salaireaffecte = null;

    #[ORM\Column(name: 'piece_id', type: 'integer', nullable: true)]
    private ?int $pieceId = null;

    #[ORM\Column(name: 'ppc', type: 'float', nullable: true)]
    private ?float $ppc = null;

    #[ORM\Column(name: 'rpc', type: 'float', nullable: true)]
    private ?float $rpc = null;

    #[ORM\Column(name: 'matricule_ancien', type: 'string', length: 70, nullable: true)]
    private ?string $matriculeAncien = null;

    #[ORM\Column(name: 'user_desactiver_id', type: 'integer', nullable: true)]
    private ?int $userDesactiverId = null;

    #[ORM\Column(name: 'date_desactiver', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateDesactiver = null;

    #[ORM\Column(name: 'duree_contract_id', type: 'integer', nullable: true)]
    private ?int $dureeContractId = null;

    #[ORM\Column(name: 'cnss', type: 'string', length: 255, nullable: true)]
    private ?string $cnss = null;

    #[ORM\Column(name: 'date_cnss', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateCnss = null;

    #[ORM\Column(name: 'cimr', type: 'string', length: 255, nullable: true)]
    private ?string $cimr = null;

    #[ORM\Column(name: 'date_cimr', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateCimr = null;

    #[ORM\Column(name: 'created', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $created = null;

    #[ORM\Column(name: 'user_updated_id', type: 'integer', nullable: true)]
    private ?int $userUpdatedId = null;

    #[ORM\Column(name: 'updated', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $updated = null;

    #[ORM\Column(name: 'user_created_id', type: 'integer', nullable: true)]
    private ?int $userCreatedId = null;

    #[ORM\Column(name: 'carte_auto_entrepreneur', type: 'string', length: 255, nullable: true)]
    private ?string $carteAutoEntrepreneur = null;

    #[ORM\Column(name: 'date_debut_carte_entrepreneur', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateDebutCarteEntrepreneur = null;

    #[ORM\Column(name: 'date_fin_carte_entrepreneur', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateFinCarteEntrepreneur = null;

    #[ORM\Column(name: 'stagiaire', type: 'boolean', nullable: true)]
    private ?bool $stagiaire = null;

    #[ORM\Column(name: 'duree_essai', type: 'string', length: 50, nullable: true)]
    private ?string $dureeEssai = null;

    #[ORM\Column(name: 'lcontrat_principal_id', type: 'integer', nullable: true)]
    private ?int $lcontratPrincipalId = null;

    #[ORM\Column(name: 'user_validate_id', type: 'integer', nullable: true)]
    private ?int $userValidateId = null;

    #[ORM\Column(name: 'statut_id', type: 'integer', nullable: true)]
    private ?int $statutId = null;

    #[ORM\Column(name: 'expired', type: 'boolean', nullable: true)]
    private ?bool $expired = null;

    #[ORM\Column(name: 'concerne', type: 'boolean', nullable: true)]
    private ?bool $concerne = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $value): self
    {
        $this->id = $value;

        return $this;
    }

    public function getEmployeId(): ?Pemploye
    {
        return $this->employeId;
    }

    public function setEmployeId(?Pemploye $value): self
    {
        $this->employeId = $value;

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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $value): self
    {
        $this->code = $value;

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

    public function getDateSortie(): ?\DateTimeImmutable
    {
        return $this->dateSortie;
    }

    public function setDateSortie(?\DateTimeImmutable $value): self
    {
        $this->dateSortie = $value;

        return $this;
    }

    public function getActive(): ?int
    {
        return $this->active;
    }

    public function setActive(?int $value): self
    {
        $this->active = $value;

        return $this;
    }

    public function getPnatureContractId(): ?int
    {
        return $this->pnatureContractId;
    }

    public function setPnatureContractId(?int $value): self
    {
        $this->pnatureContractId = $value;

        return $this;
    }

    public function getMotifSortie(): ?string
    {
        return $this->motifSortie;
    }

    public function setMotifSortie(?string $value): self
    {
        $this->motifSortie = $value;

        return $this;
    }

    public function getDateAnciennete(): ?\DateTimeImmutable
    {
        return $this->dateAnciennete;
    }

    public function setDateAnciennete(?\DateTimeImmutable $value): self
    {
        $this->dateAnciennete = $value;

        return $this;
    }

    public function getBaremeId(): ?int
    {
        return $this->baremeId;
    }

    public function setBaremeId(?int $value): self
    {
        $this->baremeId = $value;

        return $this;
    }

    public function getPriseEnCharge(): ?int
    {
        return $this->priseEnCharge;
    }

    public function setPriseEnCharge(?int $value): self
    {
        $this->priseEnCharge = $value;

        return $this;
    }

    public function getFonctionId(): ?int
    {
        return $this->fonctionId;
    }

    public function setFonctionId(?int $value): self
    {
        $this->fonctionId = $value;

        return $this;
    }

    public function getSalairegrille(): ?string
    {
        return $this->salairegrille;
    }

    public function setSalairegrille(?string $value): self
    {
        $this->salairegrille = $value;

        return $this;
    }

    public function getSalaireaffecte(): ?string
    {
        return $this->salaireaffecte;
    }

    public function setSalaireaffecte(?string $value): self
    {
        $this->salaireaffecte = $value;

        return $this;
    }

    public function getPieceId(): ?int
    {
        return $this->pieceId;
    }

    public function setPieceId(?int $value): self
    {
        $this->pieceId = $value;

        return $this;
    }

    public function getPpc(): ?float
    {
        return $this->ppc;
    }

    public function setPpc(?float $value): self
    {
        $this->ppc = $value;

        return $this;
    }

    public function getRpc(): ?float
    {
        return $this->rpc;
    }

    public function setRpc(?float $value): self
    {
        $this->rpc = $value;

        return $this;
    }

    public function getMatriculeAncien(): ?string
    {
        return $this->matriculeAncien;
    }

    public function setMatriculeAncien(?string $value): self
    {
        $this->matriculeAncien = $value;

        return $this;
    }

    public function getUserDesactiverId(): ?int
    {
        return $this->userDesactiverId;
    }

    public function setUserDesactiverId(?int $value): self
    {
        $this->userDesactiverId = $value;

        return $this;
    }

    public function getDateDesactiver(): ?\DateTimeImmutable
    {
        return $this->dateDesactiver;
    }

    public function setDateDesactiver(?\DateTimeImmutable $value): self
    {
        $this->dateDesactiver = $value;

        return $this;
    }

    public function getDureeContractId(): ?int
    {
        return $this->dureeContractId;
    }

    public function setDureeContractId(?int $value): self
    {
        $this->dureeContractId = $value;

        return $this;
    }

    public function getCnss(): ?string
    {
        return $this->cnss;
    }

    public function setCnss(?string $value): self
    {
        $this->cnss = $value;

        return $this;
    }

    public function getDateCnss(): ?\DateTimeImmutable
    {
        return $this->dateCnss;
    }

    public function setDateCnss(?\DateTimeImmutable $value): self
    {
        $this->dateCnss = $value;

        return $this;
    }

    public function getCimr(): ?string
    {
        return $this->cimr;
    }

    public function setCimr(?string $value): self
    {
        $this->cimr = $value;

        return $this;
    }

    public function getDateCimr(): ?\DateTimeImmutable
    {
        return $this->dateCimr;
    }

    public function setDateCimr(?\DateTimeImmutable $value): self
    {
        $this->dateCimr = $value;

        return $this;
    }

    public function getCreated(): ?\DateTimeImmutable
    {
        return $this->created;
    }

    public function setCreated(?\DateTimeImmutable $value): self
    {
        $this->created = $value;

        return $this;
    }

    public function getUserUpdatedId(): ?int
    {
        return $this->userUpdatedId;
    }

    public function setUserUpdatedId(?int $value): self
    {
        $this->userUpdatedId = $value;

        return $this;
    }

    public function getUpdated(): ?\DateTimeImmutable
    {
        return $this->updated;
    }

    public function setUpdated(?\DateTimeImmutable $value): self
    {
        $this->updated = $value;

        return $this;
    }

    public function getUserCreatedId(): ?int
    {
        return $this->userCreatedId;
    }

    public function setUserCreatedId(?int $value): self
    {
        $this->userCreatedId = $value;

        return $this;
    }

    public function getCarteAutoEntrepreneur(): ?string
    {
        return $this->carteAutoEntrepreneur;
    }

    public function setCarteAutoEntrepreneur(?string $value): self
    {
        $this->carteAutoEntrepreneur = $value;

        return $this;
    }

    public function getDateDebutCarteEntrepreneur(): ?\DateTimeImmutable
    {
        return $this->dateDebutCarteEntrepreneur;
    }

    public function setDateDebutCarteEntrepreneur(?\DateTimeImmutable $value): self
    {
        $this->dateDebutCarteEntrepreneur = $value;

        return $this;
    }

    public function getDateFinCarteEntrepreneur(): ?\DateTimeImmutable
    {
        return $this->dateFinCarteEntrepreneur;
    }

    public function setDateFinCarteEntrepreneur(?\DateTimeImmutable $value): self
    {
        $this->dateFinCarteEntrepreneur = $value;

        return $this;
    }

    public function getStagiaire(): ?bool
    {
        return $this->stagiaire;
    }

    public function setStagiaire(?bool $value): self
    {
        $this->stagiaire = $value;

        return $this;
    }

    public function getDureeEssai(): ?string
    {
        return $this->dureeEssai;
    }

    public function setDureeEssai(?string $value): self
    {
        $this->dureeEssai = $value;

        return $this;
    }

    public function getLcontratPrincipalId(): ?int
    {
        return $this->lcontratPrincipalId;
    }

    public function setLcontratPrincipalId(?int $value): self
    {
        $this->lcontratPrincipalId = $value;

        return $this;
    }

    public function getUserValidateId(): ?int
    {
        return $this->userValidateId;
    }

    public function setUserValidateId(?int $value): self
    {
        $this->userValidateId = $value;

        return $this;
    }

    public function getStatutId(): ?int
    {
        return $this->statutId;
    }

    public function setStatutId(?int $value): self
    {
        $this->statutId = $value;

        return $this;
    }

    public function getExpired(): ?bool
    {
        return $this->expired;
    }

    public function setExpired(?bool $value): self
    {
        $this->expired = $value;

        return $this;
    }

    public function getConcerne(): ?bool
    {
        return $this->concerne;
    }

    public function setConcerne(?bool $value): self
    {
        $this->concerne = $value;

        return $this;
    }
}