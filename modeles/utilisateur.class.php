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
    private ?Role $role = Role::User;
    private ?StatutCompte $statutCompte = StatutCompte::Actif;

    /**
     * @brief                  Constructeur de la classe Utilisateur.
     * @param integer|null $id Identifiant de l'Utilisateur
     * @param string|null $nom Nom de l'Utilisateur
     * @param string|null $mdp Mot de passe de l'Utilisateur
     * @param string|null $email Email de l'Utilisateur
     * @param string|null $cheminPhotoProfil Chemin de la photo de profil de l'Utilisateur
     */
    public function __construct(?int $id=null, ?string $nom=null, ?string $mdp=null, ?string $email=null, ?string $cheminPhotoProfil=null){
        $this->id = $id;
        $this->nom = $nom;
        $this->mdp = $mdp;
        $this->email = $email;
        $this->cheminPhotoProfil = $cheminPhotoProfil;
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



}