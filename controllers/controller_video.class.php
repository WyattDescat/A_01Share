<?php

class ControllerVideo extends Controller{
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig){
        parent::__construct($loader, $twig);
    }
    
    public function afficher(){
        $template = $this->getTwig()->load('index.html.twig');
        echo $template->render(array(
            'menu' => 'accueil'
        ));
    }
    public function lister(){
        $template = $this->getTwig()->load('videos.html.twig');
        echo $template->render(array(
            'menu' => 'videos'
        ));
    }
}