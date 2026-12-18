<?php

/**
 * @file    controller_video.class.php
 * @author  Wyatt Descat, Maëlle Pinkowski, Erwin Boyrie, Durroux Kylian
 * @brief   Définit une classe permettant de gérer les opérations sur les Vidéos.
 * @date    17/12/2026
 */



/**
 * @brief Classe ControllerVideo pour gérer les opérations sur les Vidéos.
 * 
 * @details Cette classe permet de gérer les opérations sur les Vidéos, telles que l'affichage, l'importation et la recherche.
 */
class ControllerVideo extends Controller
{
    /**
     * @brief Constructeur de la classe ControllerVideo
     *
     * @param \TWIG\Loader\FilesystemLoader $loader
     * @param \TWIG\Environment $twig
     */
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    /**
     * @brief Affiche une vidéo spécifique.
     *
     * @return void
     */
    public function afficherUneVideo()
    {
        session_start();
        if (!isset($_SESSION['authentifie']) || $_SESSION['authentifie'] !== true) {
            $authentifie = false;
        } else {
            $authentifie = true;
        }
        $idCategorie = (isset($_GET['categorie']) && $_GET['categorie'] !== '') ? (int) $_GET['categorie'] : null;
        $position = isset($_GET['position']) ? (int) $_GET['position'] : 0;


        $managerVideos = new VideoDao($this->getPdo());
        if ($idCategorie !== null) {
            $videos = $managerVideos->findByCategorie($idCategorie);
        } else {
            $videos = $managerVideos->hydrateAll($managerVideos->findAll());
        }

        $nb = count($videos);
        $video = null;
        $suivante = 0;
        $precedente = 0;
        if ($nb > 0) {
            $position = (($position % $nb) + $nb) % $nb; // pour gérer les positions négatives
            $video = $videos[$position];
            $suivante = ($position + 1) % $nb;
            $precedente = ($position - 1 + $nb) % $nb;
            $managerVideos->ajouterVue($video->getId());
        }

        $template = $this->getTwig()->load('videos.html.twig');
        echo $template->render(array(
            'menu' => 'video',
            'video' => $video,
            'suivante' => $suivante,
            'precedente' => $precedente,
            'categorieActive' => $idCategorie,
            'authentifie' => $authentifie,
            'utilisateur' => $_SESSION['utilisateur'] ?? null
        ));
    }


    /**
     * @brief Affiche le formulaire d'importation d'une vidéo.
     *
     * @return void
     */
    public function importer()
    {
        session_start();
        if (!isset($_SESSION['authentifie']) || $_SESSION['authentifie'] !== true) {
            echo "<body onLoad=\"alert('Vous devez être connecté pour importer une vidéo')\">";
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=se_connecter">';
        } else {
            $authentifie = true;
            // Menu d'importation de la video
            $template = $this->getTwig()->load('importer_video.html.twig');
            // Affichage de la page
            echo $template->render(array(
                'menu' => 'video',
                'authentifie' => $authentifie,
                'utilisateur' => $_SESSION['utilisateur'] ?? null
            ));
        }
    }

    /**
     * @brief Gère l'importation d'une vidéo.
     *
     * @return void
     */
    public function import()
    {
        session_start();
        if (!isset($_SESSION['authentifie']) || $_SESSION['authentifie'] !== true) {
            $authentifie = false;
        } else {
            $authentifie = true;
        }

        $reglesValidation = [
            'libelle' => [
                'obligatoire' => true,
                'type' => 'string',
                'longueur_min' => 1,
                'longueur_max' => 255
            ],
            'categorie' => [
                'obligatoire' => true,
                'type' => 'string'
            ],
            'description' => [
                'obligatoire' => false,
                'type' => 'string',
                'longueur_max' => 1000
            ],
            'chemin' => [
                'obligatoire' => true,
                'type' => 'file',
                'extensionsAutorisees' => ['mp4'],
                'taille_max' => 20 * 1024 * 1024 // 20 Mo
            ]
        ];

        //Instanciation de la classe de validation
        $validator = new Validator($reglesValidation);

        if (!isset($_SESSION['authentifie']) || $_SESSION['authentifie'] !== true) {
            echo "<body onLoad=\"alert('Vous devez être connecté pour importer une vidéo')\">";
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=se_connecter">';
        } else {

            $donnees = $_POST;
            $donnees['chemin'] = $_FILES['chemin'];
            $donneesValides = $validator->valider($donnees);


            // Logique d'upload de la vidéo sur le serveur (fait en branche)
            $videoFile = $_FILES['chemin'];
            $libelle = htmlentities($donnees['libelle']);
            $categorie = htmlentities($donnees['categorie']);
            $description = htmlentities($donnees['description']);
            $utilisateur = $_SESSION['utilisateur'] ?? null;
            $utilisateur = new Utilisateur($utilisateur['id'], $utilisateur['nom'], $utilisateur['email'], $utilisateur['photoProfil'], $utilisateur['role']);

            // Récupération de la catégorie de la vidéo
            $managerVideoCategorie = new VideoCategorieDao($this->getPdo());
            $tab = $managerVideoCategorie->findId($categorie);
            $videoCategorie = $managerVideoCategorie->hydrateId($tab);
            $idVideoCategorie = $videoCategorie->getId();


            // Insertion dans la BD
            $managerVideo = new VideoDao($this->getPdo());

            if (!$donneesValides) {
                $template = $this->getTwig()->load('importer_video.html.twig');
                $messageErreur = $validator->getMessagesErreurs();
                echo $template->render([
                    'menu' => 'video',
                    'messagesErreurs' => $messageErreur,
                    'authentifie' => $authentifie,
                    'utilisateur' => $_SESSION['utilisateur'] ?? null
                ]);
            } else {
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
                if (is_uploaded_file($_FILES['chemin']['tmp_name'])) {
                    echo $_FILES['chemin']['tmp_name'];
                    //Vérification du format de fichier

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
                    $utilisateurId = $utilisateur->getId();
                    $managerVideo->ajoutVideo(new Video($id, $libelle, $description, $duree,  $videoPath, 0, $idVideoCategorie, $utilisateur));
                    echo '<body onLoad="alert(\'Upload réussi\')">';
                    echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=AfficherUneVideo&categorie=' . $idVideoCategorie . '&position=0">';
                }
            }
        }
    }

    /**
     * @brief Recherche des vidéos en fonction d'un terme de recherche.
     *
     * @return void
     */
    function rechercheVideo()
    {
        session_start();
        $authentifie = isset($_SESSION['authentifie']) && $_SESSION['authentifie'] === true;

        $recherche = trim($_GET['recherche'] ?? ''); // trim pour enlever les espaces avant et après la recherche
        $managerVideo = new VideoDao($this->getPdo());
        $videos = $managerVideo->rechercheVideo($recherche);
        // choix du template
        $template = $this->getTwig()->load('resultats.html.twig');
        echo $template->render(array(
            'menu' => 'video',
            'videos' => $videos,
            'recherche' => $recherche, // passer la recherche au template pour l'afficher dans le champ de recherche
            'authentifie' => $authentifie,
            'utilisateur' => $_SESSION['utilisateur'] ?? null
        ));
    }
}
