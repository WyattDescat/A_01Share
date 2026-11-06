<?php

class Video {
    private ?int $id;
    private ?string $libelle;
    private ?string $duree;
    private ?string $categorie;
    private ?string $cheminAcces;
    private ?int $nbVus;


    public function __construct(?int $id=null, ?string $libelle=null, ?string $duree=null, ?string $categorie=null, ?string $cheminAcces=null, ?int $nbVus=null){
        $this->id = $id;
        $this->libelle = $libelle;
        $this->duree = $duree;
        $this->categorie = $categorie;
        $this->cheminAcces = $cheminAcces;
        $this->nbVus = $nbVus;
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
     * Get the value of libelle
     */ 
    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    /**
     * Set the value of libelle

     */ 
    public function setLibelle(?string $libelle): void
    {
        $this->libelle = $libelle;

    }

    /**
     * Get the value of duree
     */ 
    public function getDuree(): ?int
    {
        return $this->duree;
    }

    /**
     * Set the value of duree

     */ 
    public function setDuree(?int $duree): void
    {
        $this->duree = $duree;

    }

    /**
     * Get the value of categorie
     */ 
    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    /**
     * Set the value of categorie

     */ 
    public function setCategorie(?string $categorie): void
    {
        $this->categorie = $categorie;

    }

    /**
     * Get the value of cheminAcces
     */ 
    public function getCheminAcces(): ?string
    {
        return $this->cheminAcces;
    }

    /**
     * Set the value of cheminAcces

     */ 
    public function setCheminAcces(?string $cheminAcces): void
    {
        $this->cheminAcces = $cheminAcces;

    }

    /**
     * Get the value of nbVus
     */ 
    public function getNbVus(): ?int
    {
        return $this->nbVus;
    }

    /**
     * Set the value of nbVus

     */ 
    public function setNbVus(?int $nbVus): void
    {
        $this->nbVus = $nbVus;

    }
}