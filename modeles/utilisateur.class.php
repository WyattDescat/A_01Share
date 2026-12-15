<?php
/**
 * @file    utilisateur.class.php
 * @author  Boyrie Erwin
 * @brief   Définit une classe permettant de représenter un Utilisateur.
 * @date    14/12/2026
 */


/**
 * @brief Classe Utilisateur pour représenter un Utilisateur du site
 *
 * @details Cette classe permet de gérer les informations d'un Utilisateur, telles que
 * l'identifiant, le nom, le mot de passe, l'email et le chemin de la photo de profil.
 *
 */
class Utilisateur{
    private ?int $id;
    private ?string $nom;
    private ?string $mdp;
    private ?string $email;
    private ?string $cheminPhotoProfil;
    private ?string $dateCreation;
    private ?int $tentativesEchouees = 0;
    private ?string $dateDernierEchecConnexion = null;
    private ?StatutCompte $statutCompte = StatutCompte::Actif;
    private ?Role $role = Role::User;

    /**
     * @brief                  Constructeur de la classe Utilisateur.
     * @param integer|null $id Identifiant de l'Utilisateur
     * @param string|null $nom Nom de l'Utilisateur
     * @param string|null $mdp Mot de passe de l'Utilisateur
     * @param string|null $email Email de l'Utilisateur
     * @param string|null $cheminPhotoProfil Chemin de la photo de profil de l'Utilisateur
     */
    public function __construct(?int $id=null, ?string $nom=null, ?string $mdp=null, ?string $email=null, ?string $cheminPhotoProfil=null, ?string $dateCreation=null, ?int $tentativesEchouees=null, ?string $dateDernierEchecConnexion=null, ?StatutCompte $statutCompte=null, ?Role $role=null){
        $this->id = $id;
        $this->nom = $nom;
        $this->mdp = $mdp;
        $this->email = $email;
        $this->cheminPhotoProfil = $cheminPhotoProfil;
        $this->dateCreation = $dateCreation;
        $this->tentativesEchouees = $tentativesEchouees;
        $this->dateDernierEchecConnexion = $dateDernierEchecConnexion;
        $this->statutCompte = $statutCompte;
        $this->role = $role;
    }

    /**
     * @brief Retourne l'identifiant de l'Utilisateur
     * 
     * @return integer|null L'identifiant de l'Utilisateur
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @brief Définit l'identifiant de l'Utilisateur
     *
     * @param integer|null $id L'identifiant de l'Utilisateur
     * @return void
     */
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    /**
     * @brief Retourne le nom de l'Utilisateur
     *
     * @return string|null Le nom de l'Utilisateur
     */
    public function getNom(): ?string
    {
        return $this->nom;
    }

    /**
     * @brief Définit le nom de l'Utilisateur
     *
     * @param string|null $nom Le nom de l'Utilisateur
     * @return void
     */
    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    /**
     * @brief Retourne le mot de passe de l'Utilisateur
     *
     * @return string|null Le mot de passe de l'Utilisateur
     */
    public function getMdp(): ?string
    {
        return $this->mdp;
    }

    /**
     * @brief Définit le mot de passe de l'Utilisateur
     *
     * @param string|null $mdp Le mot de passe de l'Utilisateur
     * @return void
     */
    public function setMdp(?string $mdp): void
    {
        $this->mdp = $mdp;
    }

    /**
     * @brief Retourne l'email de l'Utilisateur
     *
     * @return string|null L'email de l'Utilisateur
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @brief Définit l'email de l'Utilisateur
     *
     * @param string|null $email L'email de l'Utilisateur
     * @return void
     */
    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    /**
     * @brief Retourne le chemin de la photo de profil de l'Utilisateur
     *
     * @return string|null Le chemin de la photo de profil de l'Utilisateur
     */
    public function getPhotoProfil(): ?string
    {
        return $this->cheminPhotoProfil;
    }

    /**
     * @brief Définit le chemin de la photo de profil de l'Utilisateur
     *
     * @param string|null $cheminPhotoProfil Le chemin de la photo de profil de l'Utilisateur
     * @return void
     */
    public function setPhotoProfil(?string $cheminPhotoProfil): void
    {
        $this->cheminPhotoProfil = $cheminPhotoProfil;
    }




    /**
     * @brief Retourne la date de création du compte de l'Utilisateur
     */ 
    public function getDateCreation(): ?string
    {
        return $this->dateCreation;
    }

    /**
     * @brief Définit la date de création du compte de l'Utilisateur
     *
     * @param string|null $dateCreation La date de création du compte de l'Utilisateur
     * @return void
     */ 
    public function setDateCreation(?string $dateCreation) : void
    {
        $this->dateCreation = $dateCreation;
    }

    /**
     * @brief Retourne le nombre de tentatives d'échec de connexion de l'Utilisateur
     *
     * @return int|null Le nombre de tentatives d'échec de connexion de l'Utilisateur
     */ 
    public function getTentativesEchouees() : ?int
    {
        return $this->tentativesEchouees;
    }

    /**
     * @brief Définit le nombre de tentatives d'échec de connexion de l'Utilisateur
     *
     * @param int|null $tentativesEchouees Le nombre de tentatives d'échec de connexion de l'Utilisateur
     * @return void
     */ 
    public function setTentativesEchouees(?int $tentativesEchouees) : void
    {
        $this->tentativesEchouees = $tentativesEchouees;
    }

    /**
     * @brief Retourne la date du dernier échec de connexion de l'Utilisateur
     *
     * @return string|null La date du dernier échec de connexion de l'Utilisateur
     */ 
    public function getDateDernierEchecConnexion() : ?string
    {
        return $this->dateDernierEchecConnexion;
    }

    /**
     * @brief Définit la date du dernier échec de connexion de l'Utilisateur
     *
     * @param string|null $dateDernierEchecConnexion La date du dernier échec de connexion de l'Utilisateur
     * @return void
     */ 
    public function setDateDernierEchecConnexion(?string $dateDernierEchecConnexion) : void
    {
        $this->dateDernierEchecConnexion = $dateDernierEchecConnexion;
    }

    /**
     * @brief Retourne le statut du compte de l'Utilisateur
     *
     * @return StatutCompte|null Le statut du compte de l'Utilisateur
     */ 
    public function getStatutCompte(): ?StatutCompte
    {
        return $this->statutCompte;
    }

    /**
     * @brief Définit le statut du compte de l'Utilisateur
     *
     * @param string|null $statutCompte Le statut du compte de l'Utilisateur
     * @return void
     */ 
    public function setStatutCompte(?string $statutCompte) : void
    {
        $this->statutCompte = $statutCompte;
    }

    /**
     * @brief Retourne le rôle de l'Utilisateur
     *
     * @return Role|null Le rôle de l'Utilisateur
     */ 
    public function getRole(): ?Role
    {
        return $this->role;
    }

    /**
     * @brief Définit le rôle de l'Utilisateur
     *
     * @param string|null $role Le rôle de l'Utilisateur
     * @return void
     */ 
    public function setRole(?string $role): void
    {
        $this->role = $role;
    }
}