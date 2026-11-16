<?php

class ControllerVideo extends Controller
{
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    public function afficher()
    {
        $template = $this->getTwig()->load('index.html.twig');
        echo $template->render(array(
            'menu' => 'accueil'
        ));
    }
    public function lister()
    {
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

    public function importer()
    {
        // Menu d'importation de la video
        $template = $this->getTwig()->load('importer_video.html.twig');
        // Affichage de la page
        echo $template->render(array(
            'menu' => 'video',
        ));
    }

    public function upload()
    {
        // Logique d'upload de la vidéo sur le serveur (fait en branche)
        echo "upload video";
        $videoFile = $_FILES['video'];
        var_dump($videoFile);
        $libelle = $_POST['libelle'];
        $categorie = $_POST['categorie'];
        $description = $_POST['description'];

        if (pathinfo($videoFile['name'])['extension'] == "mp4") {
            if (is_uploaded_file($videoFile['tmp_name'])) {
                // Vérification du format de fichier
                if (pathinfo($videoFile['tmp_name'])['extension'] == "mp4") {
                    $id = random_int(0, 9999999999); // génère un nom aléatoire
                    while (file_exists("upload/video/$id.mp4")) {
                        $id = random_int(0, 9999999999);
                    }
                    $videoPath = "upload/video/" . $id . pathinfo($videoFile['tmp_name'])['extension'];
                    move_uploaded_file($videoFile['tmp_name'], $videoPath);

                    // Insertion dans la BD
                    $video = new Video($id, $libelle, $description, null/*Faudra réussir à calculer la durée*/, $categorie, $videoPath, 0);
                    $managerVideo = new VideoDao(Bd::getInstance()->getConnexion());
                    $managerVideo->ajoutVideo($video);
                    echo '<body onLoad="alert(\'Upload réussi\')">';
                    echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=lister">';
                }
            }
        } else {
            echo '<body onLoad="alert(\'Format de vidéo invalide\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=importer">';
        }
    }
}
