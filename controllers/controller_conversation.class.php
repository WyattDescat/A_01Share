<?php

/**
 * @file    controller_conversation.class.php
 * @author  Wyatt Descat
 * @brief   Définit un contrôleur pour gérer les conversations entre utilisateurs.
 * @date    18/12/2026
 */

/**
 * @brief Classe ControllerConversation pour gérer les opérations liées aux Conversation.
 *
 * @details Cette classe permet de gérer les opérations liées aux conversations entre utilisateurs, telles que contacter un vendeur, contacter un acheteur, afficher les conversations et envoyer des messages.
 */

class ControllerConversation extends Controller {
    public function __construct(\TWIG\Loader\FilesystemLoader $loader, \TWIG\Environment $twig) {
        parent::__construct($loader, $twig);
    }

    /**
     * @brief Permet à un utilisateur de contacter le vendeur d'un ustensile.
     *
     * @details Cette méthode vérifie si l'utilisateur est connecté, récupère les informations de l'ustensile et de la conversation, puis affiche la page de conversation avec les messages échangés.
     */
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
        if ($managerConversation->find($ustensile->getProprietaire()->getId(), $ustensile->getId()) == null) {
            $idConv = $managerConversation->findIdMax() + 1; // On récupère l'ID maximum actuel et on ajoute 1 pour obtenir le nouvel ID
            $managerConversation->newConversation($idConv, $_SESSION['utilisateur']['id'], $ustensile->getProprietaire()->getId(), $ustensile->getId());
        }
        $conversation = $managerConversation->find($ustensile->getProprietaire()->getId(), $ustensile->getId());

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

    /**
     * @brief Permet au propriétaire de l'ustensile de contacter l'acheteur de son ustensile.
     *
     * @details Cette méthode vérifie si l'utilisateur est connecté, récupère les informations de l'ustensile et de la conversation, puis affiche la page de conversation avec les messages échangés.
     */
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

    /**
     * @brief Affiche toutes les conversations d'un utilisateur pour un ustensile spécifique.
     *
     * @details Cette méthode vérifie si l'utilisateur est connecté, récupère les conversations et l'ustensile, puis affiche la page des conversations.
     */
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

    /**
     * @brief Permet à un utilisateur d'envoyer un message dans une conversation.
     *
     * @details Cette méthode vérifie si l'utilisateur est connecté, récupère les informations de l'ustensile et de la conversation, puis ajoute le message à la base de données.
     */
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
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=conversation&methode=contacterAcheteur&idUstensile=' . $ustensile->getId() . '&idConv=' . $conversation->getId() . '">';
        }
        else{
            echo '<meta http-equiv="refresh" content="0;URL=?controleur=conversation&methode=contacterVendeur&id=' . $ustensile->getId() . '">';
        }
    }
}