<?php
    class ControllerUtilisateur extends Controller{
            public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig){
        parent::__construct($loader, $twig);
        }
    public function afficher(){

        $template = $this->getTwig()->load('inscription_utilisateur.html.twig');
        echo $template->render(array(
            'menu' => 'page_utilisateur',
        ));

    }

    }