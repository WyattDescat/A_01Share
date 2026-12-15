<?php

class Conversation{
    private int $id;
    private Utilisateur $idUtilisateur1;
    private Utilisateur $idUtilisateur2;
    private Ustensile $idUstensile;


    public function __construct(int $id, Utilisateur $id_utilisateur1, Utilisateur $id_utilisateur2, Ustensile $idUstensile){
        $this->id = $id;
        $this->idUtilisateur1 = $id_utilisateur1;
        $this->idUtilisateur2 = $id_utilisateur2;
        $this->idUstensile = $idUstensile;
    }

    public function getId(): int{
        return $this->id;
    }

    public function getIdUtilisateur1(): Utilisateur{
        return $this->idUtilisateur1;
    }

    public function getIdUtilisateur2(): Utilisateur{
        return $this->idUtilisateur2;
    }

    public function getIdUstensile(): Ustensile{
        return $this->idUstensile;
    }

    public function setId(int $id): void{
        $this->id = $id;
    }

    public function setIdUtilisateur1(Utilisateur $id_utilisateur1): void{
        $this->idUtilisateur1 = $id_utilisateur1;
    }

    public function setIdUtilisateur2(Utilisateur $id_utilisateur2): void{
        $this->idUtilisateur2 = $id_utilisateur2;
    }

    public function setIdUstensile(Ustensile $idUstensile): void{
        $this->idUstensile = $idUstensile;
    }

}