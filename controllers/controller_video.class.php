<?php
require_once 'vendor/autoload.php';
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
    
    public function afficherUneVideo(){
        $id = $_GET['id'];

        $managerVideos = new VideoDao($this->getPdo());
        $video = $managerVideos->find($id);
        $template = $this->getTwig()->load('videos.html.twig');
        echo $template->render(array(
            'menu' => 'video',
            'video' => $video
            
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
    public function import(){
        $managerVideo = new VideoDao($this->getPdo());

        require_once('getID3-master/getid3/getid3.php');
        $getID3 = new getID3();
        $filename= $_POST['chemin'];
        $fileinfo = $getID3->analyze($filename);
        $duree = $fileinfo['playtime_seconds'];


        $cheminVideo = $_POST['chemin'];
        $libelle = $_POST['libelle']; 
        $managerVideo->upload(new Video(null, $_POST['libelle'], $_POST['description'], $duree, $_POST['categorie'], $cheminVideo, 1));
    }
}