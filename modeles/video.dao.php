<?php
/**
 * @file    video.dao.php
 * @author  Wyatt Descat, Maëlle Pinkowski
 * @brief   Définit le DAO de la classe Video pour communiquer 
 *          avec la base de données
 * @date    15/12/2026
 */


/**
 * @brief DAO Video pour communiquer avec la base de données
 *
 * @details Cette classe permet de gérer les opérations CRUD (Create, Read, Update, Delete) pour les objets Video dans la base de données.
 * Elle utilise PDO pour interagir avec la base de données et fournit des méthodes pour trouver, ajouter et mettre à jour les vidéos.
 */

class VideoDao {
    private ?PDO $pdo;

    /**
     * @brief                  Constructeur du DAO Video.
     * @param PDO|null $pdo Identifiant de la connexion à la base de données
     */
    public function __construct(?PDO $pdo=null){
        $this->pdo = $pdo;
    }

    

    
    /**
     * @brief Retourne le PDO utilisé pour la connexion à la base de données
     *
     * @return PDO|null Le PDO utilisé pour la connexion à la base de données
     */
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * @brief Modifie le PDO utilisé pour la connexion à la base de données
     *
     * @param PDO|null $pdo Le PDO utilisé pour la connexion à la base de données
     * @return void
     */
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    /**
     * @brief Trouver une vidéo par son identifiant
     *
     * @param integer|null $id l'identifiant de la Video
     * @return Video|null L'objet Video correspondant à l'identifiant ou null si aucune vidéo n'est trouvée
     */
    public function find(int $id): ?Video{
        $sql = "SELECT * FROM ".PREFIXE_TABLE."video WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $id]);
        $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($tabAssoc){// Si une video est trouvé, on retourne un objet Video
            return $this->hydrate($tabAssoc);
        } else {
            return null;
        }
    }

    /**
     * @brief Retourne toutes les vidéos
     *
     * @return array L'ensemble des objets Video
     */
    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."video";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $video = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $video;
    }


    /**
     * @brief Retourne les Video avec la Categorie d'id $idCategorie
     *
     * @param integer $idCategorie
     * @return array|null
     */
    public function findByCategorie(int $idCategorie): ?array{
        $sql = "SELECT * FROM ".PREFIXE_TABLE."video WHERE idCategorie = :idCategorie";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':idCategorie' => $idCategorie]);
        return $this->hydrateAll($pdoStatement->fetchAll(PDO::FETCH_ASSOC));
    }

    /**
     * @brief Hydrate un objet Video à partir d'un tableau associatif
     *
     * @param array|null $tabAssoc Le tableau associatif contenant les données de la Video
     * @return Video L'objet Video hydraté
     */
    public function hydrate(?array $tabAssoc){
        $utilisateurDao = new UtilisateurDao($this->pdo);
        $utilisateur = $utilisateurDao->find($tabAssoc['idAuteur']);
        $video = new Video($tabAssoc['id'],$tabAssoc['libelle'], $tabAssoc['description'], $tabAssoc['duree'],$tabAssoc['cheminVideo'],$tabAssoc['nbVues'],$tabAssoc['idCategorie'], $utilisateur);
        return $video;
    }

    /**
     * @brief Hydrate plusieurs objets Video à partir d'un tableau associatif
     *
     * @param array|null $tab Le tableau associatif contenant les données des Videos
     * @return array L'ensemble des objets Video hydratés
     */
    public function hydrateAll(?array $tab): ?array{
        $videos = [];
        foreach($tab as $tabAssoc){
            $video = $this->hydrate($tabAssoc);
            $videos[] = $video;
        }
        return $videos;
    }

    /**
     * @brief Ajoute une vidéo à la base de données
     *
     * @param Video $video L'objet Video à ajouter
     * @return void
     */
    public function ajoutVideo(Video $video){
        $sql = "INSERT INTO ". PREFIXE_TABLE ."video (id, libelle, description, duree, cheminVideo, nbVues, idAuteur, idCategorie) VALUES (:id, :libelle, :description, :duree, :cheminVideo, :nbVues, :idAuteur, :idCategorie)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ":id" =>$video->getId(),
            ":libelle" => $video->getLibelle(),
            ":description" => $video->getDescription(),
            ":duree" => $video->getDuree(),
            ":cheminVideo" => $video->getCheminVideo(),
            ":nbVues" => $video->getNbVues(),   
            ":idAuteur" => $video->getUtilisateur()->getId(),
            ":idCategorie" => $video->getCategorie()
        ]);
    }

    /**
     * @brief Retourne l'identifiant maximum des vidéos
     *
     * @return integer|null L'identifiant maximum des vidéos ou null si aucune vidéo n'est trouvée
     */
    public function findIdMax(){
        $sql = "SELECT MAX(id) FROM " . PREFIXE_TABLE . "video";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $result = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        return $result['MAX(id)'];
    }

    /**
     * @brief Incrémente le nombre de vues d'une vidéo
     *
     * @param integer $idVideo L'identifiant de la vidéo dont le nombre de vues doit être incrémenté
     * @return void
     */
    public function ajouterVue(int $idVideo){
        $sql = "UPDATE ".PREFIXE_TABLE."video SET nbVues = nbVues + 1 WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $idVideo]);
    }

    /**
     * @brief Recherche des vidéos par libellé
     *
     * @param string $libelle Le libellé à rechercher
     * @return array|null L'ensemble des objets Video correspondant à la recherche ou null si aucune vidéo n'est trouvée
     */
    public function rechercheVideo(string $libelle): ?array{
        $sql = "SELECT * FROM ".PREFIXE_TABLE."video WHERE libelle LIKE :libelle";
    $pdoStatement = $this->pdo->prepare($sql);
    $pdoStatement->execute([':libelle' => '%' . $libelle . '%']);

    return $this->hydrateAll($pdoStatement->fetchAll(PDO::FETCH_ASSOC));
    }


}