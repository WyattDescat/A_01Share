<?php

class VideoCategorie {
    private ?int $id;
    private ?string $libelle;


    public function __construct(?int $id=null, ?string $libelle=null){
        $this->id = $id;
        $this->libelle = $libelle;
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
    
}