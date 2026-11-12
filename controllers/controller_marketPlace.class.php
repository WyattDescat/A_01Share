<?php

class ControllerMarketPlace extends Controller{
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig){
        parent::__construct($loader, $twig);
    }
    
    
    public function lister(){
        // récupération des ustensiles de la base de données
        $managerUstensiles = new UstensileDao($this->getPdo());
        $tab = $managerUstensiles->findAll();
        $ustensiles = $managerUstensiles->hydrateAll($tab);
        $template = $this->getTwig()->load('marketPlace.html.twig');
        echo $template->render(array(
            'menu' => 'marketPlace',
            'ustensiles' => $ustensiles
        ));
    }

        public function importer(){
        $template = $this->getTwig()->load('importer_ustensile.html.twig');
        // Affichage de la page
        echo $template->render(array(
            'menu' => 'ustensile',
        ));
    }
}