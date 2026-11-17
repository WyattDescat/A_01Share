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

    public function findAll(){// Méthode pour récupérer tous les ustensiles de la base de données
        $sql = "SELECT * FROM ".PREFIXE_TABLE."ustensile";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $ustensiles = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $ustensiles;
    }

    public function hydrate(?array $tabAssoc){// Méthode pour hydrater un objet Ustensile à partir d'un tableau associatif
        $ustensile = new Ustensile($tabAssoc['id'],$tabAssoc['nom'],$tabAssoc['prix'],$tabAssoc ['etat'], null,null);
        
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
    public function ajoutUstensile(Ustensile $ustensile){// Méthode pour ajouter un ustensile à la base de données
        $sql = "INSERT INTO ".PREFIXE_TABLE."ustensile (nom, idCategorie, idPhoto, prix, etat) VALUES (:nom, :categorie, :photos, :prix, :etat)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':nom' => $ustensile->getNom(),
            ':categorie' => $ustensile->getCategorie()->getId(),
            ':photos' => $ustensile->getPhotos()->getId(),
            ':prix' => $ustensile->getPrix(),
            ':etat' => $ustensile->getEtat()
        ]);
    }
    
    }