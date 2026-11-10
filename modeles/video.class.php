<?php

class Video {
    private ?int $id;
    private ?string $libelle;
    private ?string $description;
    private ?string $duree;
    private ?string $categorie;
    private ?string $cheminVideo;
    private ?int $nbVues;
    // Rajouter un attribut Utilisateur


    public function __construct(?int $id=null, ?string $libelle=null, ?string $description=null, ?string $duree=null, ?string $categorie=null, ?string $cheminAcces=null, ?int $nbVus=null){
        $this->id = $id;
        $this->libelle = $libelle;
        $this->description = $description;
        $this->duree = $duree;
        $this->categorie = $categorie;
        $this->cheminVideo = $cheminAcces;
        $this->nbVues = $nbVus;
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
    public function getCheminVideo(): ?string
    {
        return $this->cheminVideo;
    }

    /**
     * Set the value of cheminAcces

     */ 
    public function setCheminVideo(?string $cheminAcces): void
    {
        $this->cheminVideo = $cheminAcces;

    }

    /**
     * Get the value of nbVus
     */ 
    public function getNbVues(): ?int
    {
        return $this->nbVues;
    }

    /**
     * Set the value of nbVus

     */ 
    public function setNbVues(?int $nbVues): void
    {
        $this->nbVues = $nbVues;

    }

    /**
     * Get the value of description
     */ 
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Set the value of description
     */ 
    public function setDescription(?string $description): void
    {
        $this->description = $description;

    }
}