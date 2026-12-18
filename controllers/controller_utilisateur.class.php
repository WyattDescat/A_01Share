<?php

/**
 * @file    controller_utilisateur.class.php
 * @author Boyrie Erwin, Durroux Kylian
 * @brief   Définit une classe permettant de gérer les opérations sur les Utilisateur.
 * @date    14/12/2026
 */


/**
 * @brief Classe ControllerUtilisateur pour  
 * 
 * @details Cette classe permet de gérer les opérations sur les Utilisateur, telles que l'inscription, la connexion et la déconnexion.
 * 
 */
class ControllerUtilisateur extends Controller
{
    /**
     * @brief Constructeur de la classe ControllerUtilisateur.
     *
     * @param \TWIG\Loader\FilesystemLoader $loader
     * @param \TWIG\Environment $twig
     */
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    /**
     * @brief Affiche la page d'inscription de l'utilisateur.
     *
     * @return void
     */
    public function s_inscrire()
    {
        $template = $this->getTwig()->load('inscription_utilisateur.html.twig');
        echo $template->render(array(
            'menu' => 'page_utilisateur',
        ));
    }

    /**
     * @brief Gère l'inscription d'un nouvel utilisateur.
     *
     * @return void
     */
    public function inscription()
    {
        $nom = $_POST['nom'];
        $mdp = $_POST['mdp'];
        $email = $_POST['email'];
        $photo = $_FILES['photo'];
        $nomPhoto = $photo['name'];
        $extension = strtolower(pathinfo($nomPhoto, PATHINFO_EXTENSION)); // Récupération de l'extension du fichier

        // Vérification des champs obligatoires
        if (empty($nom) || empty($mdp) || empty($email)) {
            echo '<body onLoad="alert(\'Veuillez remplir tous les champs obligatoires.\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=s_inscrire">';
            return;
        }

        //Vérificatin de la disponibilité du nom d'utilisateur
        $managerUtilisateur = new UtilisateurDao($this->getPdo());
        $utilisateurExistant = $managerUtilisateur->findByNom($nom);
        if ($utilisateurExistant) {
            echo '<body onLoad="alert(\'Le pseudonyme est déjà utilisé. Veuillez en choisir un autre.\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=s_inscrire">';
            return;
        }
        // Vérification de l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo '<body onLoad="alert(\'Veuillez entrer une adresse e-mail valide.\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=s_inscrire">';
            return;
        }
        // Vérification de la disponibilité de l'email
        $utilisateurExistant = $managerUtilisateur->findByEmail($email);
        if ($utilisateurExistant) {
            echo '<body onLoad="alert(\'L\'adresse e-mail est déjà utilisée. Veuillez en choisir une autre.\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=s_inscrire">';
            return;
        }

        // Vérification du mot de passe (au moins 12 caractères)
        if (preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#^&])[A-Za-z\d@$!%*#^&]{12,40}$/D', $mdp) !== 1) {
            echo '<body onLoad="alert(\'Le mot de passe doit contenir au moins 12 caractères, au moins une majuscule, une minuscule, un chiffre et un caractère spécial.\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=s_inscrire">';
            return;
        }

        // Gestion de l'upload de la photo

        if (is_uploaded_file($photo['tmp_name'])) {
            var_dump($photo['tmp_name']);
            var_dump($photo['name']);
            $id = random_int(0, 2147483647); // génère un nom aléatoire
            while (file_exists("upload/utilisateurs/$id.$extension")) {
                $id = random_int(0, 2147483647);
            }
            $cheminPhotoProfil = __DIR__ . '/../upload/utilisateurs/' . $id . '.' . $extension;
            var_dump($photo);
            var_dump($cheminPhotoProfil);
            move_uploaded_file($photo['tmp_name'], $cheminPhotoProfil);
            $cheminPhotoProfil = 'upload/utilisateurs/' . $id . '.' . $extension;
        }

        // Création de l'utilisateur
        if (!isset($cheminPhotoProfil)) {
            $utilisateur = new Utilisateur(null, $nom, password_hash($mdp, PASSWORD_DEFAULT), $email);
        } else {
            $utilisateur = new Utilisateur(null, $nom, password_hash($mdp, PASSWORD_DEFAULT), $email, $cheminPhotoProfil);
        }

        // Insertion dans la base de données
        $managerUtilisateur = new UtilisateurDao($this->getPdo());
        var_dump($utilisateur);
        $managerUtilisateur->insert($utilisateur);

        echo "<body onLoad=\"alert(\"Inscription réussie\")\">";
        echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=afficher">';
    }

    /**
     * @brief Affiche la page de connexion de l'utilisateur.
     *
     * @return void
     */
    public function se_connecter()
    {
        $template = $this->getTwig()->load('connexion_utilisateur.html.twig');
        echo $template->render(array(
            'menu' => 'page_utilisateur',
        ));
    }

    /**
     * @brief Gère la connexion d'un utilisateur existant.
     *
     * @return void
     */
    public function connexion()
    {
        $emailSaisi = $_POST['email'];
        $mdpSaisi = $_POST['mdp'];

        $managerUtilisateur = new UtilisateurDao($this->getPdo());
        $user = $managerUtilisateur->findByEmail($emailSaisi);

        if (session_status() === PHP_SESSION_NONE) { 
            session_start(); 
        }

        if ($user == null) {
            echo "Compte introuvable";
            // header('location: index.php?controleur=utilisateur&methode=se_connecter');
        } else if (!password_verify($mdpSaisi, $user->getMdp())) {
            echo "MDP Invalide";
            // header('location: index.php?controleur=utilisateur&methode=se_connecter');
        } else {
            session_regenerate_id(true);
            $_SESSION['authentifie'] = true;
            $_SESSION['utilisateur'] = [
                'id' => $user->getId(),
                'nom' => $user->getNom(),
                'email' => $user->getEmail(),
                'photoProfil' => $user->getPhotoProfil(),
                'role' => $user->getRole()
            ];
            echo "<body onLoad=\"alert(\"Connexion réussie\")\">";
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=afficher">';
        }
    }

    public function deconnexion()
    {
        if (session_status() === PHP_SESSION_NONE) { 
            session_start(); 
        }
        session_destroy();
        echo "<body onLoad=\"alert(\"Déconnexion réussie\")\">";
        echo '<meta http-equiv="refresh" content="0;URL=?controleur=video&methode=afficher">';
    }

    /**
     * @brief Affiche la page de profil de l'utilisateur connecté.
     *
     * @return void
     */
    public function page_utilisateur()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['authentifie']) || !$_SESSION['authentifie'] || !isset($_SESSION['utilisateur']['id'])) {
            header('Location: ?controleur=utilisateur&methode=se_connecter');
            return;
        }

        $idUtilisateur = (int) $_SESSION['utilisateur']['id'];

        $managerUtilisateur = new UtilisateurDao($this->getPdo());
        $utilisateur = $managerUtilisateur->find($idUtilisateur);

        $videoDao = new VideoDao($this->getPdo());
        $ustensileDao = new UstensileDao($this->getPdo());

        $videos = $videoDao->findByAuteur($idUtilisateur);
        $ustensiles = $ustensileDao->findByProprietaire($idUtilisateur);
        $videosLikes = $videoDao->findLikedByUtilisateur($idUtilisateur);
        $videosEnregistrees = $videoDao->findSavedByUtilisateur($idUtilisateur);

        $template = $this->getTwig()->load('compte.html.twig');
        echo $template->render(array(
            'menu' => 'page_utilisateur',
            'authentifie' => true,
            'utilisateur' => $utilisateur,
            'videos' => $videos,
            'ustensiles' => $ustensiles,
            'videosLikes' => $videosLikes,
            'videosEnregistrees' => $videosEnregistrees
        ));
    }

    /**
     * @brief Traite la modification des informations du profil utilisateur.
     *
     * @return void
     */
    public function modifier_profil()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['authentifie']) || !$_SESSION['authentifie'] || !isset($_SESSION['utilisateur']['id'])) {
            header('Location: ?controleur=utilisateur&methode=se_connecter');
            return;
        }

        $idUtilisateur = (int) $_SESSION['utilisateur']['id'];
        $managerUtilisateur = new UtilisateurDao($this->getPdo());
        $utilisateur = $managerUtilisateur->find($idUtilisateur);

        if ($utilisateur === null) {
            header('Location: ?controleur=utilisateur&methode=se_connecter');
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $nouveauMdp = $_POST['mdp'] ?? '';

        $regles = [
            'nom' => [
                'obligatoire' => true,
                'type' => 'string',
                'longueur_min' => 2,
                'longueur_max' => 100
            ],
            'email' => [
                'obligatoire' => true,
                'type' => 'string',
                'longueur_max' => 100,
                'format' => FILTER_VALIDATE_EMAIL
            ]
        ];

        if (!empty($nouveauMdp)) {
            $regles['mdp'] = [
                'obligatoire' => false,
                'type' => 'string',
                'format' => '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#^&])[A-Za-z\d@$!%*#^&]{12,40}$/D'
            ];
        }

        $validator = new Validator($regles);
        if (!$validator->valider(['nom' => $nom, 'email' => $email, 'mdp' => $nouveauMdp])) {
            echo '<body onLoad="alert(\'Données invalides. Vérifiez vos champs et le format du mot de passe.\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=page_utilisateur">';
            return;
        }

        $existantNom = $managerUtilisateur->findByNom($nom);
        if ($existantNom !== null && $existantNom->getId() !== $idUtilisateur) {
            echo '<body onLoad="alert(\'Ce pseudonyme est déjà utilisé.\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=page_utilisateur">';
            return;
        }

        $existantEmail = $managerUtilisateur->findByEmail($email);
        if ($existantEmail !== null && $existantEmail->getId() !== $idUtilisateur) {
            echo '<body onLoad="alert(\'Cette adresse e-mail est déjà utilisée.\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=page_utilisateur">';
            return;
        }

        $utilisateur->setNom($nom);
        $utilisateur->setEmail($email);

        if (!empty($nouveauMdp)) {
            $utilisateur->setMdp(password_hash($nouveauMdp, PASSWORD_DEFAULT));
        }

        if (isset($_FILES['photo']) && is_uploaded_file($_FILES['photo']['tmp_name'])) {
            $extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $extensionsAutorisees = ['jpg', 'jpeg', 'png'];
            if (in_array($extension, $extensionsAutorisees, true)) {
                $idFichier = random_int(0, 2147483647);
                while (file_exists("upload/utilisateurs/$idFichier.$extension")) {
                    $idFichier = random_int(0, 2147483647);
                }
                $cheminPhysique = __DIR__ . '/../upload/utilisateurs/' . $idFichier . '.' . $extension;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $cheminPhysique)) {
                    $utilisateur->setPhotoProfil('upload/utilisateurs/' . $idFichier . '.' . $extension);
                }
            }
        }

        if ($managerUtilisateur->update($utilisateur)) {
            $_SESSION['utilisateur']['nom'] = $utilisateur->getNom();
            $_SESSION['utilisateur']['email'] = $utilisateur->getEmail();
            $_SESSION['utilisateur']['photoProfil'] = $utilisateur->getPhotoProfil();

            echo '<body onLoad="alert(\'Profil mis à jour.\')">';
        } else {
            echo '<body onLoad="alert(\'Erreur lors de la mise à jour du profil.\')">';
        }
        echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=page_utilisateur">';
    }
       
}
