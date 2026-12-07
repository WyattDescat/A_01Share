<?php
class ControllerUtilisateur extends Controller
{
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    public function s_inscrire()
    {
        $template = $this->getTwig()->load('inscription_utilisateur.html.twig');
        echo $template->render(array(
            'menu' => 'page_utilisateur',
        ));
    }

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
            echo "Veuillez remplir tous les champs obligatoires.";
            return;
        }

        // Vérification de l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Veuillez entrer une adresse e-mail valide.";
            return;
        }

        // Vérification du mot de passe (au moins 8 caractères)
        if (strlen($mdp) < 8) {
            echo "Le mot de passe doit contenir au moins 8 caractères.";
            return;
        }

        // Gestion de l'upload de la photo

        if (is_uploaded_file($photo['tmp_name'])) {
            var_dump($photo['tmp_name']);
            var_dump($photo['name']);
            $id = random_int(0, 2147483647); // génère un nom aléatoire
            while (file_exists("upload/video/$id.$extension")) {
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
        $managerUtilisateur->insert($utilisateur);

        echo "<body onLoad=\"alert(\"Inscription réussie\")\">";
        header('location: index.php');
    }

    public function se_connecter()
    {
        $template = $this->getTwig()->load('connexion_utilisateur.html.twig');
        echo $template->render(array(
            'menu' => 'page_utilisateur',
        ));
    }

    public function connexion()
    {
        $emailSaisi = $_POST['email'];
        $mdpSaisi = $_POST['mdp'];
        $managerUtilisateur = new UtilisateurDao($this->getPdo());
        $user = $managerUtilisateur->findByEmail($emailSaisi);
        if ($user == null) {
            echo "<body onLoad=\"alert(\"Compte introuvable\")\">";
            header('location: index.php?controleur=utilisateur&methode=se_connecter');
        } else if (password_hash($mdpSaisi, PASSWORD_DEFAULT) != $user->getMdp()) {
            echo "<body onLoad=\"alert(\"MDP Invalide\")\">";
            header('location: index.php?controleur=utilisateur&methode=se_connecter');
        } else {
            echo "<body onLoad=\"alert(\"Connexion réussie\")\">";
            header('location: index.php');
        }
    }
}
