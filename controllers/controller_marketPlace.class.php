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
        $managerUstensileCategorie = new Ustensile_categorieDAO($this->getPdo());
        $tab = $managerUstensileCategorie->findAll();
        $ustensile_categories = $managerUstensileCategorie->hydrateAll($tab);
        echo $template->render(array(
            'menu' => 'marketPlace',
            'ustensile_categories' => $ustensile_categories,
        ));
    }
    public function import(){
        if(isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK){
            $nomFichier = $_FILES['photo']['name'];
            $cheminTemporaire = $_FILES['photo']['tmp_name'];
            $cheminDestination = 'upload/ustensiles/' . $nomFichier;
            move_uploaded_file($cheminTemporaire, $cheminDestination);
        }
        $nom = $_POST['nom'];
        $categorie = $_POST['categorie'];
        $prix = $_POST['prix'];
        $ustensile = new Ustensile(null, $nom, $categorie, $nomFichier, $prix);
        $managerUstensiles = new UstensileDao($this->getPdo());
        $managerUstensiles->ajoutUstensile($ustensile);
        header('Location: ?controleur=MarketPlace&methode=lister');
    }
}