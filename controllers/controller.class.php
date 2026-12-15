<?php

/**
 * @file    controller.class.php
 * @author  Wyatt Descat
 * @brief   Définit une classe Controller permettant de gérer les requêtes HTTP.
 * @date    15/12/2026
 */


/**
 * @brief Classe Controller.
 *
 * @details Cette classe permet de gérer les requêtes HTTP et de coordonner les actions de l'application.
 * 
 */

class Controller{
    private ?PDO $pdo;
    private \TWIG\Loader\FilesystemLoader $loader;
    private \TWIG\Environment $twig;
    private ?array $get = null;
    private ?array $post = null;

    /**
     * @brief Constructeur de la classe Controller.
     *
     * @param \TWIG\Loader\FilesystemLoader $loader Instance de FilesystemLoader pour Twig.
     * @param \TWIG\Environment $twig Instance de Environment pour Twig.
     */

    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig)
    {
        $db = Bd::getInstance();
        $this->pdo = $db->getConnexion();

        $this->loader =  $loader;
        $this->twig = $twig;

        if(isset($_GET) && !empty($_GET)){
            $this->get = $_GET;
        }
        if(isset($_POST) && !empty($_POST)){
            $this->post = $_POST;
        }
        
        
    }
    /**
     * @brief Appelle une méthode du controller.
     *
     * @param string $methode Nom de la méthode à appeler.
     * @return mixed Résultat de l'appel de la méthode.
     * @throws Exception Si la méthode n'existe pas dans le controller.
     */
    public function call(string $methode): mixed {
        if(!method_exists($this, $methode)){
            throw new Exception("La méthode n'existe pas dans le controller __CLASS__");
        }
        return $this->$methode();
    }
    
    /**
     * @brief Retourne l'instance de PDO utilisée par le controller.
     *
     * @return PDO|null L'instance de PDO ou null si non définie.
     */
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * @brief Modifie l'instance de PDO utilisée par le controller.
     *
     * @param PDO|null $pdo Nouvelle instance de PDO ou null.
     * @return void
     */
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;

    }

    /**
     * @brief Retourne l'instance de FilesystemLoader utilisée par le controller.
     *
     * @return \TWIG\Loader\FilesystemLoader L'instance de FilesystemLoader.
     */
    public function getLoader(): \TWIG\Loader\FilesystemLoader
    {
        return $this->loader;
    }

    /**
     * @brief Modifie l'instance de FilesystemLoader utilisée par le controller.
     *
     * @param \TWIG\Loader\FilesystemLoader $loader Nouvelle instance de FilesystemLoader.
     * @return void
     */
    public function setLoader(\TWIG\Loader\FilesystemLoader $loader): void
    {
        $this->loader = $loader;

    }

    /**
     * @brief Retourne l'instance de Environment utilisée par le controller.
     *
     * @return \TWIG\Environment L'instance de Environment.
     */
    public function getTwig(): \TWIG\Environment
    {
        return $this->twig;
    }

    /**
     * @brief Modifie l'instance de Environment utilisée par le controller.
     *
     * @param \TWIG\Environment $twig Nouvelle instance de Environment.
     * @return void
     */
    public function setTwig(\TWIG\Environment $twig): void
    {
        $this->twig = $twig;

    }

    /**
     * @brief Retourne l'instance de GET utilisée par le controller.
     *
     * @return ?array L'instance de GET ou null si non définie.
     */
    public function getGet(): ?array
    {
        return $this->get;
    }

    /**
     * @brief Modifie l'instance de GET utilisée par le controller.
     *
     * @param ?array $get Nouvelle instance de GET ou null.
     * @return void
     */
    public function setGet(?array $get): void
    {
        $this->get = $get;

    }

    /**
     * @brief Retourne l'instance de POST utilisée par le controller.
     *
     * @return ?array L'instance de POST ou null si non définie.
     */
    public function getPost(): ?array
    {
        return $this->post;
    }

    /**
     * @brief Modifie l'instance de POST utilisée par le controller.
     *
     * @param ?array $post Nouvelle instance de POST ou null.
     * @return void
     */
    public function setPost(?array $post): void
    {
        $this->post = $post;

    }

}