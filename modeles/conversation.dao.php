<?php

/**
 * @file    conversation.dao.php
 * @author  Wyatt Descat
 * @brief   Définit le DAO pour la classe Conversation pour communiquer avec la base de données.
 * @date    18
 * 18/12/2026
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
     * @brief Trouve une conversation par l'identifiant du propriétaire et l'identifiant de l'ustensile.
     *
     * @param int $idProprietaire Identifiant du propriétaire de la conversation.
     * @param int $idUstensile Identifiant de l'ustensile recherché.
     * @return Conversation|null La conversation trouvée ou null si aucune conversation n'est trouvée.
     */
    public function find(int $idProprietaire,int $idUstensile): ?Conversation {
        $sql = "SELECT * FROM ".PREFIXE_TABLE."conversation WHERE (idUser1 = :idProprietaire OR idUser2 = :idProprietaire) AND idUstensile = :idUstensile";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':idProprietaire' => $idProprietaire,
            ':idUstensile' => $idUstensile
        ]);
        $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if ($tabAssoc) {
            return $this->hydrate($tabAssoc);
        } else {
            return null;
        }
    }

    /**
     * @brief Trouve une conversation par son identifiant.
     *
     * @param int $id Identifiant de la conversation.
     * @return Conversation|null La conversation trouvée ou null si aucune conversation n'est trouvée.
     */
    public function findById(int $id): ?Conversation {
        $sql = "SELECT * FROM ".PREFIXE_TABLE."conversation WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $id]);
        $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if ($tabAssoc) {
            return $this->hydrate($tabAssoc);
        } else {
            return null;
        }
    }

    /**
     * @brief Retourne toutes les conversations d'un propriétaire spécifique et d'un ustensile spécifique.
     *
     * @param int $idProprietaire Identifiant du propriétaire des conversations.
     * @param int $idUstensile Identifiant de l'ustensile recherché.
     * @return array Les conversations du propriétaire.
     */
    public function findAllByProprietaireAndUstensile(int $idProprietaire, int $idUstensile): array {
        $sql = "SELECT * FROM ".PREFIXE_TABLE."conversation WHERE (idUser1 = :idProprietaire OR idUser2 = :idProprietaire) AND idUstensile = :idUstensile";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':idProprietaire' => $idProprietaire,
            ':idUstensile' => $idUstensile
        ]);
        $tabAssoc = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        $conversations = [];
        foreach ($tabAssoc as $row) {
            $conversations[] = $this->hydrate($row);
        }
        return $conversations;
    }

    /**
     * @brief Hydrate un tableau associatif en un objet Conversation.
     *
     * @param array|null $tabAssoc Tableau associatif représentant une conversation.
     * @return Conversation|null L'objet Conversation hydraté ou null si le tableau est vide.
     */

    public function hydrate(?array $tabAssoc): ?Conversation {
        if ($tabAssoc) {
            $utilisateurDao = new UtilisateurDao($this->pdo);
            $ustensileDao = new UstensileDao($this->pdo);

            $utilisateur1 = $utilisateurDao->find($tabAssoc['idUser1']);
            $utilisateur2 = $utilisateurDao->find($tabAssoc['idUser2']);
            $ustensile = $ustensileDao->find($tabAssoc['idUstensile']);

            return new Conversation(
                (int)$tabAssoc['id'],
                $utilisateur1,
                $utilisateur2,
                $ustensile
            );
        }
        return null;
    }

    /**
     * @brief Crée une nouvelle conversation.
     *
     * @param int $id Identifiant de la conversation.
     * @param int $idUtilisateur1 Identifiant du premier utilisateur.
     * @param int $idUtilisateur2 Identifiant du deuxième utilisateur.
     * @param int $idUstensile Identifiant de l'ustensile.
     * @return void
     */
    public function newConversation(int $id, int $idUtilisateur1, int $idUtilisateur2, int $idUstensile): void {
        $sql = "INSERT INTO ".PREFIXE_TABLE."conversation (id, idUser1, idUser2, idUstensile) VALUES (:id, :idUtilisateur1, :idUtilisateur2, :idUstensile)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':id' => $id,
            ':idUtilisateur1' => $idUtilisateur1,
            ':idUtilisateur2' => $idUtilisateur2,
            ':idUstensile' => $idUstensile
        ]);
    }

    /**
     * @brief Retourne l'identifiant maximum des conversations dans la base de données.
     *
     * @return int L'identifiant maximum des conversations.
     */
    public function findIdMax(): int{
        $sql = "SELECT MAX(id) FROM " . PREFIXE_TABLE . "conversation";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $result = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if ($result['MAX(id)'] === null) {
            return 1;// Aucune conversation trouvée
        }
        return $result['MAX(id)'];
    }
}