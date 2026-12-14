<?php

class Conversation{
    private int $id;
    private int $idUtilisateur1;
    private int $idUtilisateur2;
    private int $idUstensile;


    public function __construct(int $id, int $id_utilisateur1, int $id_utilisateur2, int $idUstensile){
        $this->id = $id;
        $this->idUtilisateur1 = $id_utilisateur1;
        $this->idUtilisateur2 = $id_utilisateur2;
        $this->idUstensile = $idUstensile;
    }

    public function getId(): int{
        return $this->id;
    }

    public function getIdUtilisateur1(): int{
        return $this->idUtilisateur1;
    }

    public function getIdUtilisateur2(): int{
        return $this->idUtilisateur2;
    }

    public function getIdUstensile(): int{
        return $this->idUstensile;
    }

    public function setId(int $id): void{
        $this->id = $id;
    }

    public function setIdUtilisateur1(int $id_utilisateur1): void{
        $this->idUtilisateur1 = $id_utilisateur1;
    }

    public function setIdUtilisateur2(int $id_utilisateur2): void{
        $this->idUtilisateur2 = $id_utilisateur2;
    }

    public function setIdUstensile(int $idUstensile): void{
        $this->idUstensile = $idUstensile;
    }

}