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

    public function ajouter(Acheter $achat): void {
        $sql = "INSERT INTO ".PREFIXE_TABLE."acheter (idProprietaire, idUstensile, idAcheteur, dateMiseEnVente, dateVente, prixFinal) VALUES (:idProprietaire, :idUstensile, :idAcheteur, :dateMiseEnVente, :dateVente, :prixFinal)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':idProprietaire' => $achat->getProprietaire()->getId(),
            ':idUstensile' => $achat->getUstensile()->getId(),
            ':idAcheteur' => $achat->getAcheteur()->getId(),
            ':dateMiseEnVente' => $achat->getDateMiseEnVente()->format('Y-m-d H:i:s'),
            ':dateVente' => $achat->getDateVente()->format('Y-m-d H:i:s'),
            ':prixFinal' => $achat->getPrixFinal()
        ]);
    }

    public function modifDateVente(int $idProprietaire, int $idUstensile, int $idAcheteur, DateTime $dateVente): void {
        $sql = "UPDATE ".PREFIXE_TABLE."acheter SET dateVente = :dateVente WHERE idUstensile = :idUstensile AND idProprietaire = :idProprietaire";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':dateVente' => $dateVente->format('Y-m-d H:i:s'),
            ':idUstensile' => $idUstensile
        ]);
    }
}
