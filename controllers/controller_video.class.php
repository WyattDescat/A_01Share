<?php
class ControllerVideo extends Controller
{
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    public function afficher()
    {
        session_start();
        if (!isset($_SESSION['authentifie']) || $_SESSION['authentifie'] !== true) {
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

    public function afficherUneVideo()
    {
        $id = $_GET['id'];

        $managerVideos = new VideoDao($this->getPdo());
        // Récupération de l'id max
        $idMax = $managerVideos->findIdMax();
        // Récupération de la vidéo
        $video = $managerVideos->find($id);
        $template = $this->getTwig()->load('videos.html.twig');
        echo $template->render(array(
            'menu' => 'video',
            'video' => $video,
            'idMax' => $idMax

        ));
        $managerVideos->ajouterVue($id);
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
    public function import()
    {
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

    public function moderer()
    {
        session_start();
        if (!isset($_SESSION['authentifie']) || $_SESSION['authentifie'] !== true) {
            // page authentification
            echo '<body onLoad="alert(\'Vous devez être connecté pour accéder à cette page\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=connexion">';
        }
        if ($_SESSION['utilisateur']['role'] != 'admin') {
            echo '<body onLoad="alert(\'Vous devez être administrateur pour accéder à cette page\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=afficher">';
        } 
        $authentifie = true;

        $managerVideo = new VideoDao($this->getPdo());
        $videos = $managerVideo->findAllWithDetails();
        $template = $this->getTwig()->load('administration/videos.html.twig');
        echo $template->render(array(
            'menu' => 'video',
            'videos' => $videos,
            'authentifie' => $authentifie,
            'utilisateur' => $_SESSION['utilisateur'] ?? null
        ));
    }

    public function supprimer() {
        session_start();
        if (!isset($_SESSION['authentifie']) || $_SESSION['authentifie'] !== true) {
            // page authentification
            echo '<body onLoad="alert(\'Vous devez être connecté pour accéder à cette page\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=connexion">';
        }
        if ($_SESSION['utilisateur']['role'] != 'admin') {
            echo '<body onLoad="alert(\'Vous devez être administrateur pour accéder à cette page\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=afficher">';
        }
        $id = $_POST['id'];
        if (!isset($id) || !is_numeric($id) || $id <= 0) {
            echo '<body onLoad="alert(\'ID de vidéo manquant ou invalide\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=moderer">';
        }
        $managerVideo = new VideoDao($this->getPdo());
        if ($managerVideo->find($id) === null) {
            echo '<body onLoad="alert(\'Vidéo introuvable\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=moderer">';
        }
        $managerVideo->supprimer($id);
        echo '<body onLoad="alert(\'Vidéo supprimée\')">';
        echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=moderer">';
    }
}
