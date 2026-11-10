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
        $ustensile = new Ustensile($tabAssoc['id'],$tabAssoc['nomUstensile'], $tabAssoc['categorieUstensile'],$tabAssoc['idProprietaire'],$tabAssoc['photo'],$tabAssoc['prix']);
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
}