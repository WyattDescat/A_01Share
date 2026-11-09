<?php

class ControllerFactory{
    public static function getController($controller, \TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig){

    $controllerName="Controller".ucfirst($controller);
    var_dump($controllerName);
    if(!class_exists($controllerName)){throw new Exception("Le controller $controllerName n'existe pas");}
        return new $controllerName($loader, $twig);
    }
}