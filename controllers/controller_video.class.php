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
        // récupération des vidéos
        $managerVideo = new VideoDao($this->getPdo());
        $tab = $managerVideo->findAll();
        $videos = $managerVideo->hydrateAll($tab);
        // choix du template
        $template = $this->getTwig()->load('videos.html.twig');
        // Affichage de la page
        echo $template->render(array(
            'menu' => 'video',
            'videos' => $videos
        ));
    }

    public function importer(){
        $template = $this->getTwig()->load('importer_video.html.twig');
        // Affichage de la page
        echo $template->render(array(
            'menu' => 'video',
        ));
    }

    public function upload(){
        echo "upload video";
    }
}