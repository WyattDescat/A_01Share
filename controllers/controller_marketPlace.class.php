<?php

class ControllerMarketPlace extends Controller{
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig){
        parent::__construct($loader, $twig);
    }
    
    
    public function lister(){
        $template = $this->getTwig()->load('marketPlace.html.twig');
        echo $template->render(array(
            'menu' => 'marketPlace'
            
        ));
    }
}