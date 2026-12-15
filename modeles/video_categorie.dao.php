<?php
/**
 * @file    video_categorie.dao.php
 * @author  Wyatt Descat
 * @brief   Définit le DAO de la classe VideoCategorie pour communiquer 
 *          avec la base de données
 * @date    15/12/2026
 */


/**
 * @brief DAO VideoCategorie pour communiquer avec la base de données
 *
 * @details Cette classe permet de gérer les opérations CRUD (Create, Read, Update, Delete) pour les objets VideoCategorie dans la base de données.
 * Elle utilise PDO pour interagir avec la base de données et fournit des méthodes pour trouver, ajouter et mettre à jour les catégories de vidéos.
 */

class VideoCategorieDao {
    private ?PDO $pdo;

    /**
     * @brief                  Constructeur du DAO VideoCategorie.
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
     * @brief Recherche une catégorie de vidéos par son libellé
     *
     * @param string|null $libelle Le libellé de la catégorie de vidéos
     * @return array|null Les informations de la catégorie de vidéos trouvée
     */
    public function findId(?string $libelle): ?array{
        $sql = "SELECT id FROM ".PREFIXE_TABLE."video_categorie WHERE libelle= :libelle";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("libelle"=>$libelle));
        $video_categorie = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        return $video_categorie;
    }

    /**
     * @brief Retourne toutes les catégories de vidéos
     *
     * @return array|null Les informations des catégories de vidéos trouvées
     */
    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."video_categorie";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $video_categorie = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $video_categorie;
    }

    /**
     * @brief Hydrate un objet VideoCategorie avec les données d'un tableau associatif avec uniquement l'id
     *
     * @param array $tableauAssoc Le tableau associatif contenant les données de la catégorie de vidéos
     * @return VideoCategorie|null L'objet VideoCategorie hydraté
     */
    public function hydrateId($tableauAssoc): ?VideoCategorie
    {
        $video_categorie = new VideoCategorie($tableauAssoc['id']);
        return $video_categorie;
    }

    /**
     * @brief Hydrate un objet VideoCategorie avec les données d'un tableau associatif
     *
     * @param array $tableauAssoc Le tableau associatif contenant les données de la catégorie de vidéos
     * @return VideoCategorie|null L'objet VideoCategorie hydraté
     */
    public function hydrate($tableauAssoc): ?VideoCategorie
    {
        $video_categorie = new VideoCategorie($tableauAssoc['id'], $tableauAssoc['libelle']);
        return $video_categorie;
    }

    /**
     * @brief Hydrate plusieurs objets VideoCategorie avec les données d'un tableau d'associatifs
     *
     * @param array|null $tab Le tableau d'associatifs contenant les données des catégories de vidéos
     * @return array|null Les objets VideoCategorie hydratés
     */
    public function hydrateAll(?array $tab): ?array{
        $video_categories = [];
        foreach($tab as $tabAssoc){
            $video_categorie = $this->hydrate($tabAssoc);
            $video_categories[] = $video_categorie;
        }
        return $video_categories;
    }

}