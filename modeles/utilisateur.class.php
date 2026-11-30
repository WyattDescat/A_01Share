<?php

class Utilisateur{
    private ?int $id;
    private ?string $nom;
    private ?string $mdp;
    private ?string $email;
    private ?Photo $photoProfil;

    public function __construct(?int $id=null, ?string $nom=null, ?string $mdp=null, ?string $email=null, ?Photo $photoProfil=null){
        $this->id = $id;
        $this->nom = $nom;
        $this->mdp = $mdp;
        $this->email = $email;
        $this->photoProfil = $photoProfil;
    }

    /**
     * Get the value of id
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    /**
     * Get the value of nom
     */
    public function getNom(): ?string
    {
        return $this->nom;
    }

    /**
     * Set the value of nom
     */
    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    /**
     * Get the value of mdp
     */
    public function getMdp(): ?string
    {
        return $this->mdp;
    }

    /**
     * Set the value of mdp
     */
    public function setMdp(?string $mdp): void
    {
        $this->mdp = $mdp;
    }

    /**
     * Get the value of email
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * Set the value of email
     */
    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    /**
     * Get the value of photoProfil
     */
    public function getPhotoProfil(): ?Photo
    {
        return $this->photoProfil;
    }

    /**
     * Set the value of photoProfil
     */
    public function setPhotoProfil(?Photo $photoProfil): void
    {
        $this->photoProfil = $photoProfil;
    }



}