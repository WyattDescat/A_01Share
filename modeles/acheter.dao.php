<?php

class AcheterDAO {

    private ?PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }

    public function setPdo(PDO $pdo): void {
        $this->pdo = $pdo;
    }

    public function miseEnLigne(Acheter $achat): void {
        $sql = "INSERT INTO ".PREFIXE_TABLE."acheter (idProprietaire, idUstensile, idAcheteur, dateMiseEnVente, dateVente, prixFinal) VALUES (:idProprietaire, :idUstensile, :idAcheteur, :dateMiseEnVente, :dateVente, :prixFinal)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':idProprietaire' => $achat->getProprietaire()->getId(),
            ':idUstensile' => $achat->getUstensile()->getId(),
            ':idAcheteur' => null,
            ':dateMiseEnVente' => $achat->getDateMiseEnVente()->format('Y-m-d H:i:s'),
            ':dateVente' => null,
            ':prixFinal' => null,
        ]);
    }

    public function ajouterDateVente(int $idProprietaire, int $idUstensile, int $idAcheteur, DateTime $dateVente, float $prixFinal): void {
        $sql = "UPDATE ".PREFIXE_TABLE."acheter SET dateVente = :dateVente AND idAcheteur = :idAcheteur AND prixFinal = :prixFinal WHERE idUstensile = :idUstensile AND idProprietaire = :idProprietaire";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':dateVente' => $dateVente->format('Y-m-d H:i:s'),
            ':idAcheteur' => $idAcheteur,
            ':prixFinal' => $prixFinal,
            ':idUstensile' => $idUstensile,
            ':idProprietaire' => $idProprietaire
        ]);
    }
}
