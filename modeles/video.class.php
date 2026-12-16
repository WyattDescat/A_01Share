<?php
/**
 * @file    video.class.php
 * @author  Wyatt Descat
 * @brief   Définit une classe permettant de représenter une Video avec
 *          son Utilisateur et sa Categorie(entrée, plat, ...).
 * @date    03/12/2026
 */


/**
 * @brief Classe Video pour représenter une vidéo de recette de cuisine
 *
 * @details Cette classe permet de gérer les informations d'une vidéo, telles que
 * l'identifiant, le libelle, la description, la durée, l'identifiant d'une categorie, le chemin de la vidéo,
 * le nombre de vues et l'auteur de la vidéo.
 *
 * La catégorie est représentée par un identifiant qui nous permet de faire un lien vers 
 * un objet VideoCategorie et l'auteur est représenté par un objet Utilisateur.
 * 
 */
 
class Video {
    private ?int $id;
    private ?string $libelle;
    private ?string $description;
    private ?float $duree;
    private ?int $categorie;
    private ?string $cheminVideo;
    private ?int $nbVues;
    private ?Utilisateur $utilisateur; // Rajouter un attribut Utilisateur

    /**
     * @brief                  Constructeur de la classe Video.
     * @param integer|null $id Identifiant de la Video
     * @param string|null $libelle Libelle de la Video
     * @param string|null $description Description de la Video
     * @param float|null $duree Duree en seconde de la Video
     * @param string|null $cheminAcces Le chemin pour accéder à la Video
     * @param integer|null $nbVus Le nombre de vues de la Video
     * @param integer|null $categorie L'identifiant d'une VideoCategorie de la Video.
     * @param Utilisateur|null $utilisateur L'auteur de la Video.
     */

    public function __construct(?int $id = null, ?string $libelle = null, ?string $description = null, ?float $duree = null, ?string $cheminAcces = null, ?int $nbVus = null, ?int $categorie = null, ?Utilisateur $utilisateur = null){
        $this->id = $id;
        $this->libelle = $libelle;
        $this->description = $description;
        $this->duree = $duree;
        $this->categorie = $categorie;
        $this->cheminVideo = $cheminAcces;
        $this->nbVues = $nbVus;
        $this->utilisateur = $utilisateur;
    }
    


    /**
     * @brief Retourne l'identifiant de la Video
     *
     * @return integer|null L'identifiant de la Video
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @brief Modifie l'identifiant de la Video
     *
     * @param integer|null $id l'identifiant de la Video
     * @return void
     */
    public function setId(?int $id): void
    {
        $this->id = $id;

    }

    /**
     * @brief Retourne le libelle de la Video
     *
     * @return string|null Le libelle de la Video
     */
    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    /**
     * @brief Modifie le libelle de la Video
     *
     * @param string|null $libelle Le libelle de la Video
     * @return void
     */
    public function setLibelle(?string $libelle): void
    {
        $this->libelle = $libelle;

    }

    /**
     * @brief Retourne la description de la Video
     *
     * @return string|null La description de la Video
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @brief Modifie la description de la Video
     *
     * @param string|null $description La description de la Video
     * @return void
     */
    public function setDescription(?string $description): void
    {
        $this->description = $description;

    }

    /**
     * @brief Retourne la duree en seconde de la Video
     *
     * @return float|null La duree en seconde de la Video
     */
    public function getDuree(): ?float
    {
        return $this->duree;
    }

    /**
     * @brief Modifie la duree en seconde de la Video
     *
     * @param float|null $duree La duree en seconde de la Video
     * @return void
     */
    public function setDuree(?float $duree): void
    {
        $this->duree = $duree;

    }

    /**
     * @brief Retourne l'identifiant de la Categorie de la Video
     *
     * @return int|null L'identifiant de la Categorie de la Video
     */
    public function getCategorie(): ?int
    {
        return $this->categorie;
    }

    /**
     * @brief Modifie l'identifiant de la Categorie de la Video
     *
     * @param int|null $categorie L'identifiant de la Categorie de la Video
     * @return void
     */
    public function setCategorie(?int $categorie): void
    {
        $this->categorie = $categorie;

    }

    /**
     * @brief Retourne le chemin relatif de la Video en chaine de caractère
     *
     * @return string|null Le chemin relatif de la Video en chaine de caractère
     */
    public function getCheminVideo(): ?string
    {
        return $this->cheminVideo;
    }

    /**
     * @brief Modifie le chemin relatif de la Video en chaine de caractère
     *
     * @param string|null $cheminAcces Le chemin relatif de la Video en chaine de caractère
     * @return void
     */
    public function setCheminVideo(?string $cheminAcces): void
    {
        $this->cheminVideo = $cheminAcces;

    }

    /**
     * @brief Retourne le nombre de vues de la Video 
     *
     * @return string|null Le nombre de vues de la Video 
     */
    public function getNbVues(): ?int
    {
        return $this->nbVues;
    }

    /**
     * @brief Modifie le nombre de vues de la Video
     *
     * @param int|null $nbVues Le nombre de vues de la Video
     * @return void
     */
    public function setNbVues(?int $nbVues): void
    {
        $this->nbVues = $nbVues;

    }

    /**
     * @brief Retourne l'auteur de la Video
     *
     * @return Utilisateur L'auteur de la Video
     */
    public function getUtilisateur(): Utilisateur
    {
        return $this->utilisateur;
    }

    /**
     * @brief Modifie l'auteur de la Video
     *
     * @param Utilisateur $utilisateur L'auteur de la Video
     * @return void
     */
    public function setUtilisateur(Utilisateur $utilisateur): void
    {
        $this->utilisateur = $utilisateur;

    }


    
}