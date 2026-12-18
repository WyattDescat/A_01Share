<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ajout du code commun à toutes les pages
require_once 'include.php';

// $template = $twig->load('index.html.twig');
// echo $template->render();

try {
    if (isset($_GET['controleur'])) {
        $controllerName = $_GET['controleur'];
    } else {
        $controllerName = "";
    }
    if (isset($_GET['methode'])) {
        $methode = $_GET['methode'];
    } else {
        $methode = "";
    }

    if ($controllerName == "" && $methode == "") {
        $controllerName = "video";
        $methode = "afficher";
    }

    if ($controllerName == "") {
        throw new Exception("Le controleur n'est pas défini");
    }
    if ($methode == "") {
        throw new Exception("La méthode n'est pas défini");
    }

    $controller = ControllerFactory::getController($controllerName, $loader, $twig);
    $controller->call($methode);
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
