<?php
class UstensileDao {
    private ?PDO $pdo;

    public function __construct(?PDO $pdo=null){
        $this->pdo = $pdo;
    }

    /**
     * Get the value of pdo
     */ 
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * Set the value of pdo
     *
     */ 
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."ustensile";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $ustensiles = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $ustensiles;
    }

    public function hydrate(?array $tabAssoc){
        $ustensile = new Ustensile($tabAssoc['id'],$tabAssoc['nom'], $tabAssoc['categorie'],$tabAssoc['photos'],$tabAssoc['prix']);
        return $ustensile;
    }

    public function hydrateAll(?array $tab): ?array{
        $ustensiles = [];
        foreach($tab as $tabAssoc){
            $ustensile = $this->hydrate($tabAssoc);
            $ustensiles[] = $ustensile;
        }
        return $ustensiles;
    }
    public function ajoutUstensile(Ustensile $ustensile){
        $sql = "INSERT INTO ".PREFIXE_TABLE."ustensile (nom, categorie, photos, prix) VALUES (:nom, :categorie, :photos, :prix)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':nom' => $ustensile->getNom(),
            ':categorie' => $ustensile->getCategorie(),
            ':photos' => $ustensile->getPhotos(),
            ':prix' => $ustensile->getPrix()
        ]);
    }
}