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


    
    public function find(int $id): ?Ustensile{// Méthode pour trouver un ustensile par son ID
        $sql = "SELECT * FROM ".PREFIXE_TABLE."ustensile WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $id]);
        $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($tabAssoc){// Si un ustensile est trouvé, on retourne un objet Ustensile
            return $this->hydrate($tabAssoc);
        } else {
            return null;
        }
    }

    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."ustensile";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $ustensiles = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $ustensiles;
    }

    public function hydrate(?array $tabAssoc){
        $ustensile = new Ustensile($tabAssoc['id'],$tabAssoc['nom'],$tabAssoc['prix'],$tabAssoc ['etat'], null,null, $tabAssoc['description']);
        
        $categorieDAO = new Ustensile_categorieDAO($this->pdo);
        $categorie = $categorieDAO->findCategorieById($tabAssoc['idCategorie']);
        $ustensile->setCategorie($categorie);
        
        $photoDAO = new photoDAO($this->pdo);
        $photo = $photoDAO->findPhotoById($tabAssoc['idPhoto']);
        $ustensile->setPhotos($photo);

        return $ustensile;
    }

    public function hydrateAll(?array $tab): ?array{// Méthode pour hydrater un tableau d'objets Ustensile à partir d'un tableau associatif
        $ustensiles = [];
        foreach($tab as $tabAssoc){
            $ustensile = $this->hydrate($tabAssoc);
            $ustensiles[] = $ustensile;
        }
        return $ustensiles;
    }
    public function ajoutUstensile(Ustensile $ustensile){
        $sql = "INSERT INTO ".PREFIXE_TABLE."ustensile (nom, idCategorie, idPhoto, prix, etat, description) VALUES (:nom, :categorie, :photos, :prix, :etat, :description)";// On prépare la requête SQL pour insérer un nouvel ustensile dans la base de données sans l'id car auto incrémenté
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':nom' => $ustensile->getNom(),
            ':categorie' => $ustensile->getCategorie()->getId(),
            ':photos' => $ustensile->getPhotos()->getId(),
            ':prix' => $ustensile->getPrix(),
            ':etat' => $ustensile->getEtat(),
            ':description' => $ustensile->getDescription()
        ]);
    }

    public function findByProprietaire(int $idProprietaire): array
    {
        $sql = "SELECT * FROM " . PREFIXE_TABLE . "ustensile WHERE idProprietaire = :idProprietaire ORDER BY id DESC";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':idProprietaire' => $idProprietaire]);
        $lignes = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);

        if (!$lignes) {
            return [];
        }

        return $this->hydrateAll($lignes);
    }
}