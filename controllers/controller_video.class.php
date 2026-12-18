<?php
class ControllerVideo extends Controller{
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig){
        parent::__construct($loader, $twig);
    }

    public function afficher(){
        if(!isset($_SESSION['authentifie']) || $_SESSION['authentifie'] !== true){
            $authentifie = false;
        } else {
            $authentifie = true;
        }

        $template = $this->getTwig()->load('index.html.twig');
        echo $template->render(array(
            'menu' => 'accueil',
            'authentifie' => $authentifie,
            'utilisateur' => $_SESSION['utilisateur'] ?? null
        ));
    }
    
    public function afficherUneVideo(){
    $id = (int) ($_GET['id'] ?? 0);
    if ($id <= 0) {
        header('Location: ./?controleur=video&methode=afficher');
        return;
    }

    $managerVideos = new VideoDao($this->getPdo());
    $idMax = $managerVideos->findIdMax();
    $video = $managerVideos->find($id);

    $nbLikes = $managerVideos->compterLikes($id);
    $aLike = false;
    if (!empty($_SESSION['authentifie']) && !empty($_SESSION['utilisateur']['id'])) {
        $aLike = $managerVideos->aLike($id, (int) $_SESSION['utilisateur']['id']);
    }

    $managerVideos->ajouterVue($id);

    $template = $this->getTwig()->load('videos.html.twig');
    echo $template->render(array(
        'menu' => 'video',
        'video' => $video,
        'idMax' => $idMax,
        'nbLikes' => $nbLikes,
        'aLike' => $aLike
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

    public function importer()
    {
        // Menu d'importation de la video
        $template = $this->getTwig()->load('importer_video.html.twig');
        // Affichage de la page
        echo $template->render(array(
            'menu' => 'video',
        ));
    }
    public function import(){
        // Logique d'upload de la vidéo sur le serveur (fait en branche)
        $videoFile = $_FILES['chemin'];
        $libelle = $_POST['libelle'];
        $categorie = $_POST['categorie'];
        $description = $_POST['description'];
        
        // Récupération de la catégorie de la vidéo
        $managerVideoCategorie = new VideoCategorieDao($this->getPdo());
        $tab = $managerVideoCategorie->findId($categorie);
        $videoCategorie = $managerVideoCategorie->hydrateId($tab);
        $idVideoCategorie = $videoCategorie->getId();

        if ($videoFile['error'] !== UPLOAD_ERR_OK) {
            $errors = [
                UPLOAD_ERR_INI_SIZE   => 'La vidéo dépasse la limite upload_max_filesize du serveur.',
                UPLOAD_ERR_FORM_SIZE  => 'La vidéo dépasse la taille maximale autorisée par le formulaire.',
                UPLOAD_ERR_PARTIAL    => 'La vidéo n’a été que partiellement transférée.',
                UPLOAD_ERR_NO_FILE    => 'Aucun fichier sélectionné.',
                UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant sur le serveur.',
                UPLOAD_ERR_CANT_WRITE => 'Impossible d’écrire le fichier sur le disque.',
            ];
            exit($errors[$videoFile['error']] ?? 'Erreur inconnue lors de l’upload.');
        }

        // Insertion dans la BD
        $managerVideo = new VideoDao($this->getPdo());

        if (true) {
            if (is_uploaded_file($_FILES['chemin']['tmp_name'])) {
                echo $_FILES['chemin']['tmp_name'];
                //Vérification du format de fichier
                var_dump($videoFile);
                //if (pathinfo($videoFile['tmp_name'])['extension'] == "mp4") {
                    $id = $managerVideo->findIdMax() + 1; // génère un id issus idMax + 1
                    while (file_exists("upload/video/$id.mp4")) {
                       $id = $managerVideo->findIdMax() + 1;
                    }
                
                $videoPath = "./upload/videos/" . $id . ".mp4";
                echo $videoPath;
                if (!move_uploaded_file($videoFile['tmp_name'], $videoPath)) {
                    throw new Exception("Upload échoué !");
                }

                

                $getID3 = new getID3();
                $fileinfo = $getID3->analyze($videoPath);
                $duree = $fileinfo['playtime_seconds'];
                echo "<br>" . $duree;
                $managerVideo->ajoutVideo(new Video($id, $libelle, $description, $duree,  $videoPath, 0, $idVideoCategorie));
                echo '<body onLoad="alert(\'Upload réussi\')">';
                echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=lister">';
                }
        } else {
            echo '<body onLoad="alert(\'Format de vidéo invalide\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=importer">';
        }
          
    }

    public function liker()
    {
        if (!isset($_SESSION['authentifie']) || !$_SESSION['authentifie'] || !isset($_SESSION['utilisateur']['id'])) {
            header('Location: ./?controleur=utilisateur&methode=se_connecter');
            return;
        }

        $idVideo = (int) ($_POST['idVideo'] ?? $_GET['idVideo'] ?? $_GET['id'] ?? 0);
        if ($idVideo <= 0) {
            header('Location: ./?controleur=video&methode=afficher');
            return;
        }

        $idUtilisateur = (int) $_SESSION['utilisateur']['id'];
        $videoDao = new VideoDao($this->getPdo());

        if ($videoDao->aLike($idVideo, $idUtilisateur)) {
            $videoDao->retirerLike($idVideo, $idUtilisateur);
        } else {
            $videoDao->ajouterLike($idVideo, $idUtilisateur);
        }

        header('Location: ./?controleur=video&methode=afficherUneVideo&id=' . $idVideo);
    }
}
