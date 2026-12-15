<?php

/**
 * @file    conversation.dao.php
 * @author  Wyatt Descat
 * @brief   Définit le DAO pour la classe Conversation pour communiquer avec la base de données.
 * @date    15/12/2026
 */


/**
 * @brief Classe ConversationDao pour gérer les opérations de la base de données liées aux conversations.
 *
* @details Cette classe permet de gérer les opérations CRUD (Create, Read, Update, Delete) pour les objets Ustensile dans la base de données.
 * Elle utilise PDO pour interagir avec la base de données et fournit des méthodes pour trouver, ajouter et mettre à jour les ustensiles.
 */

class ConversationDao {
    
    private PDO $pdo;

    /**
     * @brief Constructeur de la classe ConversationDao.
     * @param PDO $pdo Instance de PDO pour la connexion à la base de données.
     */
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * @brief Retourne l'instance de PDO utilisée par le DAO.
     *
     * @return PDO L'instance de PDO.
     */
    public function getPdo(): PDO {
        return $this->pdo;
    }

    /**
     * @brief Modifie l'instance de PDO utilisée par le DAO.
     *
     * @param PDO $pdo Nouvelle instance de PDO.
     * @return void
     */
    public function setPdo(PDO $pdo): void {
        $this->pdo = $pdo;
    }

    /**
     * @brief Recherche une conversation entre deux utilisateurs pour un ustensile donné.
     *
     * @param Utilisateur $idUtilisateur1 Identifiant du premier utilisateur.
     * @param Utilisateur $idUtilisateur2 Identifiant du deuxième utilisateur.
     * @param Ustensile $idUstensile Identifiant de l'ustensile recherché.
     * @return Conversation|null La conversation trouvée ou null si aucune conversation n'existe.
     */

    public function find(Utilisateur $idUtilisateur1, Utilisateur $idUtilisateur2, Ustensile $idUstensile): ?Conversation {
        $sql = "SELECT * FROM ".PREFIXE_TABLE."conversation WHERE idUtilisateur1 = :idUtilisateur1 AND idUtilisateur2 = :idUtilisateur2 AND idUstensile = :idUstensile";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':idUtilisateur1' => $idUtilisateur1->getId(),
            ':idUtilisateur2' => $idUtilisateur2->getId(),
            ':idUstensile' => $idUstensile->getId()
        ]);
        $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if ($tabAssoc) {
            return $this->hydrate($tabAssoc);
        } else {
            return null;
        }
    }

    /**
     * @brief Hydrate un tableau associatif en un objet Conversation.
     *
     * @param array|null $tabAssoc Tableau associatif représentant une conversation.
     * @return Conversation|null L'objet Conversation hydraté ou null si le tableau est vide.
     */

    public function hydrate(?array $tabAssoc): ?Conversation {
        if ($tabAssoc) {
            return new Conversation(
                $tabAssoc['id'],
                $tabAssoc['idUtilisateur1'],
                $tabAssoc['idUtilisateur2'],
                $tabAssoc['idUstensile']
            );
        }
        return null;
    }

    /**
     * @brief Crée une nouvelle conversation entre deux utilisateurs pour un ustensile donné.
     *
     * @param Utilisateur $idUtilisateur1 Identifiant du premier utilisateur.
     * @param Utilisateur $idUtilisateur2 Identifiant du deuxième utilisateur.
     * @param Ustensile $idUstensile Identifiant de l'ustensile recherché.
     * @return void
     */
    public function newConversation(Utilisateur $idUtilisateur1, Utilisateur $idUtilisateur2, Ustensile $idUstensile): void {
        $sql = "INSERT INTO ".PREFIXE_TABLE."conversation (idUtilisateur1, idUtilisateur2, idUstensile) VALUES (:idUtilisateur1, :idUtilisateur2, :idUstensile)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':idUtilisateur1' => $idUtilisateur1->getId(),
            ':idUtilisateur2' => $idUtilisateur2->getId(),
            ':idUstensile' => $idUstensile->getId()
        ]);
    }
}