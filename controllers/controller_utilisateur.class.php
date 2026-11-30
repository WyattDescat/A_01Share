<?php
    class ControllerUtilisateur extends Controller{
            public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig){
        parent::__construct($loader, $twig);
        }
    }