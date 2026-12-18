<?php

class Acheter {

    private Utilisateur $proprietaire;
    private Ustensile $ustensile;
    private ?Utilisateur $acheteur;
    private DateTime $dateMiseEnVente;
    private ?DateTime $dateVente;
    private ?float $prixFinal;

    public function __construct(Utilisateur $proprietaire, Ustensile $ustensile, ?Utilisateur $acheteur, DateTime $dateMiseEnVente, ?DateTime $dateVente, ?float $prixFinal) {
        $this->proprietaire = $proprietaire;
        $this->ustensile = $ustensile;
        $this->acheteur = $acheteur;
        $this->dateMiseEnVente = $dateMiseEnVente;
        $this->dateVente = $dateVente;
        $this->prixFinal = $prixFinal;
    }

    public function getProprietaire(): Utilisateur {
        return $this->proprietaire;
    }

    public function getUstensile(): Ustensile {
        return $this->ustensile;
    }

    public function getAcheteur(): Utilisateur {
        return $this->acheteur;
    }

    public function getDateMiseEnVente(): DateTime {
        return $this->dateMiseEnVente;
    }

    public function getDateVente(): DateTime {
        return $this->dateVente;
    }

    public function getPrixFinal(): float {
        return $this->prixFinal;
    }

    public function setProprietaire(Utilisateur $proprietaire): void {
        $this->proprietaire = $proprietaire;
    }

    public function setUstensile(Ustensile $ustensile): void {
        $this->ustensile = $ustensile;
    }

    public function setAcheteur(Utilisateur $acheteur): void {
        $this->acheteur = $acheteur;
    }

    public function setDateMiseEnVente(DateTime $dateMiseEnVente): void {
        $this->dateMiseEnVente = $dateMiseEnVente;
    }

    public function setDateVente(DateTime $dateVente): void {
        $this->dateVente = $dateVente;
    }

    public function setPrixFinal(float $prixFinal): void {
        $this->prixFinal = $prixFinal;
    }
    
}