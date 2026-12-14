<?php

namespace App\Entity;

use App\Repository\PemployeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity(repositoryClass: PemployeRepository::class)]
#[ORM\Table(name: 'pemploye')]
class Pemploye
{
    #[ORM\Id]
    #[ORM\Column(name: 'id', type: 'integer', nullable: false, unique: true)]
    private ?int $id = null;

    #[ORM\OneToMany(mappedBy: 'employeId', targetEntity: Lcontract::class)]
    private Collection $contracts;

    public function __construct()
    {
        $this->contracts = new ArrayCollection();
    }

    #[ORM\Column(name: 'code', type: 'string', length: 50, nullable: true)]
    private ?string $code = null;

    #[ORM\Column(name: 'matricule', type: 'string', length: 50, nullable: true)]
    private ?string $matricule = null;

    #[ORM\Column(name: 'nom', type: 'string', length: 50, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(name: 'prenom', type: 'string', length: 255, nullable: true)]
    private ?string $prenom = null;

    #[ORM\Column(name: 'active', type: 'integer', nullable: true)]
    private ?int $active = null;

    #[ORM\Column(name: 'situation_familiale_id_id', type: 'integer', nullable: true)]
    private ?int $situationFamilialeIdId = null;

    #[ORM\Column(name: 'date_naissance', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateNaissance = null;

    #[ORM\Column(name: 'lieu_naissance', type: 'string', length: 50, nullable: true)]
    private ?string $lieuNaissance = null;

    #[ORM\Column(name: 'sexe', type: 'string', length: 50, nullable: true)]
    private ?string $sexe = null;

    #[ORM\Column(name: 'nombre_enfants', type: 'integer', nullable: true)]
    private ?int $nombreEnfants = null;

    #[ORM\Column(name: 'nbr_pris_en_charge', type: 'integer', nullable: true)]
    private ?int $nbrPrisEnCharge = null;

    #[ORM\Column(name: 'cin', type: 'string', length: 50, nullable: true)]
    private ?string $cin = null;

    #[ORM\Column(name: 'adresse1', type: 'string', length: 255, nullable: true)]
    private ?string $adresse1 = null;

    #[ORM\Column(name: 'adresse2', type: 'string', length: 255, nullable: true)]
    private ?string $adresse2 = null;

    #[ORM\Column(name: 'code_postal', type: 'string', length: 50, nullable: true)]
    private ?string $codePostal = null;

    #[ORM\Column(name: 'ville', type: 'string', length: 50, nullable: true)]
    private ?string $ville = null;

    #[ORM\Column(name: 'pays', type: 'string', length: 50, nullable: true)]
    private ?string $pays = null;

    #[ORM\Column(name: 'nationalite', type: 'string', length: 50, nullable: true)]
    private ?string $nationalite = null;

    #[ORM\Column(name: 'tel1', type: 'integer', nullable: true)]
    private ?int $tel1 = null;

    #[ORM\Column(name: 'tel2', type: 'integer', nullable: true)]
    private ?int $tel2 = null;

    #[ORM\Column(name: 'email', type: 'string', length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'created', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $created = null;

    #[ORM\Column(name: 'contacturgent', type: 'string', length: 255, nullable: true)]
    private ?string $contacturgent = null;

    #[ORM\Column(name: 'prenomurgence', type: 'string', length: 255, nullable: true)]
    private ?string $prenomurgence = null;

    #[ORM\Column(name: 'nomurgence', type: 'string', length: 255, nullable: true)]
    private ?string $nomurgence = null;

    #[ORM\Column(name: 'degredeparente', type: 'string', length: 255, nullable: true)]
    private ?string $degredeparente = null;

    #[ORM\Column(name: 'adresseurgence', type: 'string', length: 255, nullable: true)]
    private ?string $adresseurgence = null;

    #[ORM\Column(name: 'teleurgence', type: 'string', length: 255, nullable: true)]
    private ?string $teleurgence = null;

    #[ORM\Column(name: 'villeurgence', type: 'string', length: 255, nullable: true)]
    private ?string $villeurgence = null;

    #[ORM\Column(name: 'prenomconjoint', type: 'string', length: 255, nullable: true)]
    private ?string $prenomconjoint = null;

    #[ORM\Column(name: 'nomconjoint', type: 'string', length: 255, nullable: true)]
    private ?string $nomconjoint = null;

    #[ORM\Column(name: 'datenaiconjoint', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $datenaiconjoint = null;

    #[ORM\Column(name: 'nomprenompere', type: 'string', length: 255, nullable: true)]
    private ?string $nomprenompere = null;

    #[ORM\Column(name: 'nomprenommere', type: 'string', length: 255, nullable: true)]
    private ?string $nomprenommere = null;

    #[ORM\Column(name: 'stc', type: 'boolean', nullable: true)]
    private ?bool $stc = null;

    #[ORM\Column(name: 'user_updated_id', type: 'integer', nullable: true)]
    private ?int $userUpdatedId = null;

    #[ORM\Column(name: 'updated', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $updated = null;

    #[ORM\Column(name: 'roles', type: 'text', nullable: false)]
    private ?string $roles = null;

    #[ORM\Column(name: 'password', type: 'string', length: 255, nullable: false)]
    private ?string $password = null;

    #[ORM\Column(name: 'nombre_jour_conge', type: 'float', nullable: true)]
    private ?float $nombreJourConge = null;

    #[ORM\Column(name: 'is_first_login', type: 'boolean', nullable: true)]
    private ?bool $isFirstLogin = null;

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

    public function getContracts(): Collection
    {
        return $this->contracts;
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

    public function getMatricule(): ?string
    {
        return $this->matricule;
    }

    public function setMatricule(?string $value): self
    {
        $this->matricule = $value;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $value): self
    {
        $this->nom = $value;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $value): self
    {
        $this->prenom = $value;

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

    public function getSituationFamilialeIdId(): ?int
    {
        return $this->situationFamilialeIdId;
    }

    public function setSituationFamilialeIdId(?int $value): self
    {
        $this->situationFamilialeIdId = $value;

        return $this;
    }

    public function getDateNaissance(): ?\DateTimeImmutable
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(?\DateTimeImmutable $value): self
    {
        $this->dateNaissance = $value;

        return $this;
    }

    public function getLieuNaissance(): ?string
    {
        return $this->lieuNaissance;
    }

    public function setLieuNaissance(?string $value): self
    {
        $this->lieuNaissance = $value;

        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(?string $value): self
    {
        $this->sexe = $value;

        return $this;
    }

    public function getNombreEnfants(): ?int
    {
        return $this->nombreEnfants;
    }

    public function setNombreEnfants(?int $value): self
    {
        $this->nombreEnfants = $value;

        return $this;
    }

    public function getNbrPrisEnCharge(): ?int
    {
        return $this->nbrPrisEnCharge;
    }

    public function setNbrPrisEnCharge(?int $value): self
    {
        $this->nbrPrisEnCharge = $value;

        return $this;
    }

    public function getCin(): ?string
    {
        return $this->cin;
    }

    public function setCin(?string $value): self
    {
        $this->cin = $value;

        return $this;
    }

    public function getAdresse1(): ?string
    {
        return $this->adresse1;
    }

    public function setAdresse1(?string $value): self
    {
        $this->adresse1 = $value;

        return $this;
    }

    public function getAdresse2(): ?string
    {
        return $this->adresse2;
    }

    public function setAdresse2(?string $value): self
    {
        $this->adresse2 = $value;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(?string $value): self
    {
        $this->codePostal = $value;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(?string $value): self
    {
        $this->ville = $value;

        return $this;
    }

    public function getPays(): ?string
    {
        return $this->pays;
    }

    public function setPays(?string $value): self
    {
        $this->pays = $value;

        return $this;
    }

    public function getNationalite(): ?string
    {
        return $this->nationalite;
    }

    public function setNationalite(?string $value): self
    {
        $this->nationalite = $value;

        return $this;
    }

    public function getTel1(): ?int
    {
        return $this->tel1;
    }

    public function setTel1(?int $value): self
    {
        $this->tel1 = $value;

        return $this;
    }

    public function getTel2(): ?int
    {
        return $this->tel2;
    }

    public function setTel2(?int $value): self
    {
        $this->tel2 = $value;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $value): self
    {
        $this->email = $value;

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

    public function getContacturgent(): ?string
    {
        return $this->contacturgent;
    }

    public function setContacturgent(?string $value): self
    {
        $this->contacturgent = $value;

        return $this;
    }

    public function getPrenomurgence(): ?string
    {
        return $this->prenomurgence;
    }

    public function setPrenomurgence(?string $value): self
    {
        $this->prenomurgence = $value;

        return $this;
    }

    public function getNomurgence(): ?string
    {
        return $this->nomurgence;
    }

    public function setNomurgence(?string $value): self
    {
        $this->nomurgence = $value;

        return $this;
    }

    public function getDegredeparente(): ?string
    {
        return $this->degredeparente;
    }

    public function setDegredeparente(?string $value): self
    {
        $this->degredeparente = $value;

        return $this;
    }

    public function getAdresseurgence(): ?string
    {
        return $this->adresseurgence;
    }

    public function setAdresseurgence(?string $value): self
    {
        $this->adresseurgence = $value;

        return $this;
    }

    public function getTeleurgence(): ?string
    {
        return $this->teleurgence;
    }

    public function setTeleurgence(?string $value): self
    {
        $this->teleurgence = $value;

        return $this;
    }

    public function getVilleurgence(): ?string
    {
        return $this->villeurgence;
    }

    public function setVilleurgence(?string $value): self
    {
        $this->villeurgence = $value;

        return $this;
    }

    public function getPrenomconjoint(): ?string
    {
        return $this->prenomconjoint;
    }

    public function setPrenomconjoint(?string $value): self
    {
        $this->prenomconjoint = $value;

        return $this;
    }

    public function getNomconjoint(): ?string
    {
        return $this->nomconjoint;
    }

    public function setNomconjoint(?string $value): self
    {
        $this->nomconjoint = $value;

        return $this;
    }

    public function getDatenaiconjoint(): ?\DateTimeImmutable
    {
        return $this->datenaiconjoint;
    }

    public function setDatenaiconjoint(?\DateTimeImmutable $value): self
    {
        $this->datenaiconjoint = $value;

        return $this;
    }

    public function getNomprenompere(): ?string
    {
        return $this->nomprenompere;
    }

    public function setNomprenompere(?string $value): self
    {
        $this->nomprenompere = $value;

        return $this;
    }

    public function getNomprenommere(): ?string
    {
        return $this->nomprenommere;
    }

    public function setNomprenommere(?string $value): self
    {
        $this->nomprenommere = $value;

        return $this;
    }

    public function getStc(): ?bool
    {
        return $this->stc;
    }

    public function setStc(?bool $value): self
    {
        $this->stc = $value;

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

    public function getRoles(): ?string
    {
        return $this->roles;
    }

    public function setRoles(?string $value): self
    {
        $this->roles = $value;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $value): self
    {
        $this->password = $value;

        return $this;
    }

    public function getNombreJourConge(): ?float
    {
        return $this->nombreJourConge;
    }

    public function setNombreJourConge(?float $value): self
    {
        $this->nombreJourConge = $value;

        return $this;
    }

    public function getIsFirstLogin(): ?bool
    {
        return $this->isFirstLogin;
    }

    public function setIsFirstLogin(?bool $value): self
    {
        $this->isFirstLogin = $value;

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
