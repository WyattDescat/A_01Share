<?php 
/**
 * @file    controller_accueil.class.php
 * @author  Erwin Boyrie, Wyatt Descat
 * @brief   Définit une classe permettant de gérer l'affichage de la page d'accueil.
 * @date    18/12/2026
 */



/**
 * @brief Classe ControllerAccueil pour gérer l'affichage de la page d'accueil.
 * 
 * @details Cette classe permet de gérer l'affichage de la page d'accueil du site, en utilisant le moteur de templates Twig pour générer le contenu HTML.
 */
class ControllerAccueil extends Controller{

    /**
     * @brief Constructeur de la classe ControllerAccueil.
     *
     * @param \TWIG\Loader\FilesystemLoader $loader
     * @param \TWIG\Environment $twig
     */
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    /**
     * @brief Affiche la page d'accueil.
     *
     * @return void
     */
    public function afficher()
    {
        session_start();
        if (!isset($_SESSION['authentifie']) || $_SESSION['authentifie'] !== true) {
            $authentifie = false;
        } else {
            $authentifie = true;
        }
        $template = $this->getTwig()->load('index.html.twig');
        echo $template->render(array(
            'menu' => 'accueil',
            'authentifie' => $authentifie,
            'utilisateur' => $_SESSION['utilisateur'] ?? null
        ));
    }
}
