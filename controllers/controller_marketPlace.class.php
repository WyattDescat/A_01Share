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

        $managerUstensileCategorie = new Ustensile_categorieDAO($this->getPdo());
        $tabCategorie = $managerUstensileCategorie->findAll();
        $ustensile_categories = $managerUstensileCategorie->hydrateAll($tabCategorie);

        $managerPhoto = new photoDAO($this->getPdo());
        $tabPhoto = $managerPhoto->findAll();
        $photos = $managerPhoto->hydrateAll($tabPhoto);

        $template = $this->getTwig()->load('marketPlace.html.twig');
        echo $template->render(array(
            'menu' => 'marketPlace',
            'ustensiles' => $ustensiles,
            'ustensile_categories' => $ustensile_categories,
            'photos' => $photos
        ));
    }

    public function importer(){// Méthode pour afficher le formulaire d'importation d'un ustensile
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
        session_start();
        if (!isset($_SESSION['utilisateur'])) {
            echo '<body onLoad="alert(\'Vous devez être connecté pour importer un ustensile\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=se_connecter">';
            return;
        }
        $nom = $_POST['nom'];
        $categorie = $_POST['categorie'];
        $managerUstensileCategorie = new Ustensile_categorieDAO($this->getPdo());
        $categorie = $managerUstensileCategorie->findCategorieByName($categorie);// On récupère l'objet catégorie correspondant au nom de la catégorie sélectionnée
        $prix = $_POST['prix'];
        $etat = $_POST['etat'];
        $description = $_POST['description'];

        $nomFichier = $_FILES['photo']['name'];
        $cheminTemporaire = $_FILES['photo']['tmp_name'];// On récupère le chemin temporaire du fichier téléchargé
        $cheminDestination = 'upload/ustensiles/' . $nomFichier;
        move_uploaded_file($cheminTemporaire, $cheminDestination);// On déplace le fichier téléchargé vers le dossier de destination
           
        $photo = new photo(null, $cheminDestination);// On crée un nouvel objet photo avec le chemin de la photo téléchargée
        $managerPhoto = new photoDAO($this->getPdo());// On crée un nouvel objet photoDAO pour gérer les photos dans la base de données
        $managerPhoto->ajoutPhoto($photo);// On ajoute la photo à la base de données et on récupère l'ID généré par la base de données pour l'objet photo

        $managerUtilisateur = new UtilisateurDAO($this->getPdo());
        $utilisateur = $managerUtilisateur->find($_SESSION['utilisateur']['id']);

        $managerUstensiles = new UstensileDao($this->getPdo());
        $idUstensile = $managerUstensiles->findIdMax() + 1; // On récupère l'ID maximum actuel et on ajoute 1 pour obtenir le nouvel ID
        $ustensile = new Ustensile($idUstensile, $nom, $description, $prix, $etat, $categorie, $utilisateur, $photo,);// On crée un nouvel ustensile avec les données du formulaire sans la photo pour l'instant
        var_dump($ustensile->getId());
        $managerUstensiles->ajoutUstensile($ustensile); // On ajoute l'ustensile à la base de données
        switch ($etat) {
            case 'À vendre':

                $managerAcheter = new AcheterDAO($this->getPdo());
                // On ajoute l'ustensile à la table acheter avec la date de mise en vente et sans date de vente ni acheteur
                $managerAcheter->miseEnLigne(new Acheter($utilisateur, $ustensile, null, new DateTime(), null, null));
                break;
            case 'À donner':
                // À faire
                break;
            case 'À prêter':
                // À faire
                break;
            default:
                break;
        }
        
        
        header('Location: ?controleur=MarketPlace&methode=lister');

        
    }
    public function afficher(){
        session_start();
        $id = $_GET['id'];

        $managerUstensiles = new UstensileDao($this->getPdo());
        $ustensile = $managerUstensiles->find($id);
        $template = $this->getTwig()->load('page_ustensile.html.twig');
        echo $template->render(array(
            'menu' => 'page_ustensile',
            'ustensile' => $ustensile,
            'utilisateur' => $_SESSION['utilisateur']
            
        ));
        
    }

    public function acheter(){
        session_start();
        if (!isset($_SESSION['utilisateur'])) {
            echo '<body onLoad="alert(\'Vous devez être connecté pour acheter un ustensile\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=se_connecter">';
            return;
        }
        $id = $_GET['id'];

        $managerUstensiles = new UstensileDao($this->getPdo());
        $ustensile = $managerUstensiles->find($id);
        $template = $this->getTwig()->load('acheter_ustensile.html.twig');
        echo $template->render(array(
            'menu' => 'acheter',
            'ustensile' => $ustensile
            
        ));
    }

    public function payer(){
        session_start();
        $reglesValidation = [
            'TitulaireCB' => [
                'obligatoire' => true,
                'type' => 'string',
                'longueur_min' => 5,
                'longueur_max' => 50,
                'format' => '/^[a-zA-ZÀ-ÿ ]+$/'
                    ],
            'numeroCarteBancaire' => [
                'obligatoire' => true,
                'type' => 'numeric',
                'longueur_exacte' => 16
                ],
            'dateExpirationMonth' => [
                'obligatoire' => true,
                'type' => 'numeric',
                'plage_min' => 0,
                'plage_max' => 12,
                'longueur_exacte' => 2
                ],
            'dateExpirationYear' => [
                'obligatoire' => true,
                'type' => 'string',
                'plage_min' => 0,
                'plage_max' => 99,
                'longueur_exacte' => 2
                ],
            'cvc' => [
                'obligatoire' => true,
                'type' => 'numeric',
                'plage_min' => 0,
                'plage_max' => 999,
                'longueur_exacte' => 3
                ],
        ];
        
        // Instanciation de la classe de validation
        $validator = new Validator($reglesValidation);

        // Récupération des données du formulaire
        $donnees = $_POST;

        // Validation des données
        $donneesValides = $validator->valider($donnees);
        

        $dateLimite = new DateTime();
        $annee = 2000 + $donnees['dateExpirationYear'];
        $mois = $donnees['dateExpirationMonth'];
        $dateExpiration = DateTime::createFromFormat('!Y-m', $annee . '-' .$mois);

        // Création des managers pour interagir avec la base de données
        $managerAcheter = new AcheterDAO($this->getPdo());
        $managerUstensiles = new UstensileDao($this->getPdo());

        if (($donneesValides) && ($dateExpiration !== false) && ($dateExpiration > $dateLimite)){
            // Si les données sont valides et que la date d'expiration est correcte, on modifie l'état de l'ustensile en "vendu" et on ajoute la date de vente dans la table "acheter"
            $managerUstensiles->modifEtatUstensile($_GET['id'], 'vendu');

            // Récupération de l'ustensile pour obtenir l'idProprietaire et le prixFinal
            $ustensile = $managerUstensiles->find($_GET['id']);
            $managerAcheter->ajouterDateVente($ustensile->getProprietaire()->getId(), $_GET['id'], $_SESSION['utilisateur']['id'], new DateTime(), $ustensile->getPrix());
            echo '<body onLoad="alert(\'Paiement réussi\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=marketPlace&methode=lister">';
        }
        else{
            
            $ustensile = $managerUstensiles->find($_GET['id']);
            $template = $this->getTwig()->load('acheter_ustensile.html.twig');
            if ($dateExpiration == false){
                $validator->setMessagesErreurs("La date n'est pas dans le bon format");
            }
            if ($dateExpiration < $dateLimite){
                $validator->setMessagesErreurs("La date a expiré");
            }
            $messagesErreurs = $validator->getMessagesErreurs();
            echo $template->render([
                'menu' => 'acheter',
                'ustensile' => $ustensile,
                'messagesErreurs' => $messagesErreurs
            ]);
            

        }

       
    }

    public function contacterVendeur(){
        session_start();
        if (!isset($_SESSION['utilisateur'])) {
            echo '<body onLoad="alert(\'Vous devez être connecté pour contacter le vendeur\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=se_connecter">';
            return;
        }
        $id = $_GET['id'];
        
        // Affichage des informations de l'ustensile.
        $managerUstensiles = new UstensileDao($this->getPdo());
        $ustensile = $managerUstensiles->find($id);
        
        
        $managerConversation = new ConversationDao($this->getPdo());
        if ($managerConversation->find($_SESSION['utilisateur']['id'], $ustensile->getProprietaire()->getId(), $ustensile->getId()) == null) {
            $idConv = $managerConversation->findIdMax() + 1; // On récupère l'ID maximum actuel et on ajoute 1 pour obtenir le nouvel ID
            $managerConversation->newConversation($idConv, $_SESSION['utilisateur']['id'], $ustensile->getProprietaire()->getId(), $ustensile->getId());
        }
        $conversation = $managerConversation->find($_SESSION['utilisateur']['id'], $ustensile->getProprietaire()->getId(), $ustensile->getId());

        $managerMessage = new MessageDao($this->getPdo());
        $messages = $managerMessage->findAllByConversationId($conversation->getId());

        $template = $this->getTwig()->load('conversation.html.twig');
        echo $template->render(array(
            'menu' => 'contacter',
            'ustensile' => $ustensile,
            'messages' => $messages,
            'utilisateur' => $_SESSION['utilisateur']
        ));
    }

    public function contacterAcheteur(){
        session_start();
        if (!isset($_SESSION['utilisateur'])) {
            echo '<body onLoad="alert(\'Vous devez être connecté pour contacter le vendeur\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=se_connecter">';
            return;
        }
        $idUstensile = $_GET['idUstensile'];
        $idConv = $_GET['idConv'];
        
        // Affichage des informations de l'ustensile.
        $managerUstensiles = new UstensileDao($this->getPdo());
        $ustensile = $managerUstensiles->find($idUstensile);
        
        
        $managerConversation = new ConversationDao($this->getPdo());
        if ($managerConversation->findById($idConv) == null) {
            echo '<body onLoad="alert(\'La conversation n\'existe pas\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=marketPlace&methode=afficher&id=' . $ustensile->getId() . '">';
        }
        $conversation = $managerConversation->findById($idConv);

        $managerMessage = new MessageDao($this->getPdo());
        $messages = $managerMessage->findAllByConversationId($conversation->getId());

        $template = $this->getTwig()->load('conversation.html.twig');
        echo $template->render(array(
            'menu' => 'contacter',
            'ustensile' => $ustensile,
            'messages' => $messages,
            'utilisateur' => $_SESSION['utilisateur']
        ));
    }

    public function afficherConversations(){
        session_start();
        if (!isset($_SESSION['utilisateur'])) {
            echo '<body onLoad="alert(\'Vous devez être connecté pour afficher vos conversations\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=se_connecter">';
            return;
        }
        $id = $_GET['id'];
        $managerConversation = new ConversationDao($this->getPdo());
        $conversations = $managerConversation->findAllByProprietaireAndUstensile($_SESSION['utilisateur']['id'], $id);

        $managerUstensiles = new UstensileDao($this->getPdo());
        $ustensile = $managerUstensiles->find($id);

        $template = $this->getTwig()->load('conversations.html.twig');
        echo $template->render(array(
            'menu' => 'contacter',
            'conversations' => $conversations,
            'ustensile' => $ustensile,
            'utilisateur' => $_SESSION['utilisateur']
        ));
    }

    public function envoyerMessage(){
        session_start();
        if (!isset($_SESSION['utilisateur'])) {
            echo '<body onLoad="alert(\'Vous devez être connecté pour contacter le vendeur\')">';
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=utilisateur&methode=se_connecter">';
            return;
        }
        $id = $_GET['id'];
        $contenu = $_POST['message'];
        $managerUstensiles = new UstensileDao($this->getPdo());
        $ustensile = $managerUstensiles->find($id);
        $managerConversation = new ConversationDao($this->getPdo());
        $conversation = $managerConversation->find($ustensile->getProprietaire()->getId(), $ustensile->getId());
        $managerMessage = new MessageDao($this->getPdo());
        $idMessage = $managerMessage->findIdMax() + 1; // On récupère l'ID maximum actuel et on ajoute 1 pour obtenir le nouvel ID
        $managerUtilisateur = new UtilisateurDAO($this->getPdo());
        $utilisateur = $managerUtilisateur->find($_SESSION['utilisateur']['id']);
        $message = new Message($idMessage, date('Y-m-d H:i:s'), $contenu, $utilisateur, $conversation, null);
        $idMessage = $managerMessage->findIdMax() + 1; // On récupère l'ID maximum actuel et on ajoute 1 pour obtenir le nouvel ID
        $managerMessage->ajouterMessage($idMessage, $message->getIdConversation()->getId(), $message->getIdExpediteur()->getId(), $message->getContenu(), null);
        if ($ustensile->getProprietaire()->getId() == $_SESSION['utilisateur']['id']){
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=marketPlace&methode=contacterAcheteur&idUstensile=' . $ustensile->getId() . '&idConv=' . $conversation->getId() . '">';
        }
        else{
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=marketPlace&methode=contacterVendeur&id=' . $ustensile->getId() . '">';
        }
    }
}
