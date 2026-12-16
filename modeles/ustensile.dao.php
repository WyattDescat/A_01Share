<?php
/**
 * @file    ustensile.dao.php
 * @author  Erwin Boyrie
 * @brief   Définit le DAO de la classe Ustensile pour communiquer 
 *          avec la base de données
 * @date    15/12/2026
 */


/**
 * @brief DAO Ustensile pour communiquer avec la base de données
 *
 * @details Cette classe permet de gérer les opérations CRUD (Create, Read, Update, Delete) pour les objets Ustensile dans la base de données.
 * Elle utilise PDO pour interagir avec la base de données et fournit des méthodes pour trouver, ajouter et mettre à jour les ustensiles.
 */
class UstensileDao {
    private ?PDO $pdo;

    /**
     * @brief Constructeur de la classe UstensileDao
     *
     * @param ?PDO $pdo L'objet PDO pour communiquer avec la base de données
     */
    public function __construct(?PDO $pdo=null){
        $this->pdo = $pdo;
    }

    /**
     * @brief Retourne le PDO utilisé pour la connexion à la base de données
     *
     * @return PDO|null
     */ 
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * @brief Définit le PDO utilisé pour la connexion à la base de données
     *
     * @param ?PDO $pdo L'objet PDO pour communiquer avec la base de données
     * @return void
     */
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }


    /**
     * @brief Trouve un ustensile par son identifiant
     *
     * @param int $id L'identifiant de l'ustensile
     * @return Ustensile|null L'ustensile trouvé ou null s'il n'est pas trouvé
     */
    public function find(int $id): ?Ustensile{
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

    /**
     * @brief Retourne tous les ustensiles
     *
     * @return array|null Un tableau d'ustensiles ou null s'il n'y en a pas
     */
    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."ustensile";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $ustensiles = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $ustensiles;
    }

    /**
     * @brief Hydrate un objet Ustensile à partir d'un tableau associatif
     *
     * @param ?array $tabAssoc Le tableau associatif contenant les données de l'ustensile
     * @return Ustensile|null L'ustensile hydraté ou null s'il n'est pas valide
     */
    public function hydrate(?array $tabAssoc){

        $categorieDAO = new Ustensile_categorieDAO($this->pdo);
        $categorie = $categorieDAO->findCategorieById($tabAssoc['idCategorie']);

        $utilisateurDAO = new UtilisateurDAO($this->pdo);
        var_dump($tabAssoc['idProprietaire']); // Ajoutez cette ligne pour vérifier la valeur de l'ID du propriétaire
        $proprietaire = $utilisateurDAO->find($tabAssoc['idProprietaire']);

        $photoDAO = new photoDAO($this->pdo);
        $photo = $photoDAO->findPhotoById($tabAssoc['idPhoto']);

        $ustensile = new Ustensile($tabAssoc['id'],$tabAssoc['nom'], $tabAssoc['description'], $tabAssoc['prix'],$tabAssoc ['etat'], $categorie, $proprietaire, $photo);

        return $ustensile;
    }

    /**
     * @brief Hydrate tous les objets Ustensile à partir d'un tableau associatif
     *
     * @param ?array $tab Le tableau associatif contenant les données des ustensiles
     * @return array|null Un tableau d'ustensiles ou null s'il n'y en a pas
     */
    public function hydrateAll(?array $tab): ?array{// Méthode pour hydrater un tableau d'objets Ustensile à partir d'un tableau associatif
        $ustensiles = [];
        foreach($tab as $tabAssoc){
            $ustensile = $this->hydrate($tabAssoc);
            $ustensiles[] = $ustensile;
        }
        return $ustensiles;
    }

    /**
     * @brief Ajoute un nouvel ustensile à la base de données
     *
     * @param Ustensile $ustensile L'ustensile à ajouter
     * @return void
     */
    public function ajoutUstensile(Ustensile $ustensile){
        $sql = "INSERT INTO ".PREFIXE_TABLE."ustensile (nom, idCategorie, idProprietaire, idPhoto, prix, etat, description) VALUES (:nom, :categorie, :proprietaire, :photos, :prix, :etat, :description)";// On prépare la requête SQL pour insérer un nouvel ustensile dans la base de données sans l'id car auto incrémenté
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':nom' => $ustensile->getNom(),
            ':categorie' => $ustensile->getCategorie()->getId(),
            ':proprietaire' => $ustensile->getProprietaire()->getId(),
            ':photos' => $ustensile->getPhotos()->getId(),
            ':prix' => $ustensile->getPrix(),
            ':etat' => $ustensile->getEtat(),
            ':description' => $ustensile->getDescription()
        ]);
    }

    public function modifEtatUstensile(int $id, string $etat){
        $sql = "UPDATE ".PREFIXE_TABLE."ustensile SET etat = :etat WHERE id = :id";// On prépare la requête SQL pour modifier l'état d'un ustensile dans la base de données
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':etat' => $etat,
            ':id' => $id
        ]);
    }
    
    public function supprimerUstensile(int $id){
        $sql = "DELETE FROM " . PREFIXE_TABLE. "ustensile WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $id]);
        
    }

    public function findIdMax(){
        $sql = "SELECT MAX(id) FROM " . PREFIXE_TABLE . "ustensile";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $result = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        return $result['MAX(id)'];
    }
    
}