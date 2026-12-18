<?php
/**
 * @file    message.dao.php
 * @author  Wyatt Descat
 * @brief   Définit le DAO de la classe Message pour communiquer 
 *          avec la base de données
 * @date    18/12/2026
 */


/**
 * @brief DAO Message pour communiquer avec la base de données
 *
 * @details Cette classe permet de gérer les opérations CRUD (Create, Read, Update, Delete) pour les objets Message dans la base de données.
 * Elle utilise PDO pour interagir avec la base de données et fournit des méthodes pour trouver, ajouter et mettre à jour les messages.
 */

class MessageDao {
    private PDO $pdo;
    /**
     * @brief Constructeur de la classe MessageDao
     *
     * @param PDO $pdo L'objet PDO pour communiquer avec la base de données
     */
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * @brief Retourne le PDO utilisé pour la connexion à la base de données
     *
     * @return PDO
     */
    public function getPdo(): PDO {
        return $this->pdo;
    }

    /**
     * @brief Retourne tous les messages d'une conversation spécifique
     *
     * @param int $idConversation L'identifiant de la conversation
     * @return array Les messages de la conversation
     */
    public function findAllByConversationId(int $idConversation): array {
        $sql = "SELECT * FROM ".PREFIXE_TABLE."message WHERE idConv = :idConversation ORDER BY date ASC";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':idConversation' => $idConversation]);
        $tabAssoc = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        $messages = [];
        foreach ($tabAssoc as $row) {
            $messages[] = $this->hydrate($row);
        }
        return $messages;
    }

    /**
     * @brief Hydrate un tableau associatif en un objet Message
     *
     * @param array|null $tabAssoc Le tableau associatif représentant un message
     * @return Message|null L'objet Message hydraté ou null si le tableau est vide
     */

    public function hydrate(?array $tabAssoc): ?Message {
        if ($tabAssoc) {
            $utilisateurDao = new UtilisateurDao($this->pdo);
            $conversationDao = new ConversationDao($this->pdo);
            $photoDao = new PhotoDao($this->pdo);

            $utilisateur = $utilisateurDao->find($tabAssoc['idExpediteur']);
            $conversation = $conversationDao->findById($tabAssoc['idConv']);

            $photoDAO = new photoDAO($this->pdo);
            $photo = $photoDAO->findPhotoById($tabAssoc['idPhoto']);

            return new Message(
                $tabAssoc['id'],
                $tabAssoc['date'],
                $tabAssoc['contenu'],
                $utilisateur,
                $conversation,
                $photo
            );
        }
        return null;
    }

    /**
     * @brief Ajoute un nouveau message à la base de données
     *
     * @param int $id L'identifiant du message
     * @param int $idConversation L'identifiant de la conversation associée
     * @param int $idUtilisateur L'identifiant de l'utilisateur expéditeur
     * @param string|null $contenu Le contenu du message
     * @param Photo|null $photos Les photos associées au message
     * @return void
     */
    public function ajouterMessage(int $id, int $idConversation, int $idUtilisateur, ?string $contenu, ?Photo $photos): void {
        $sql = "INSERT INTO ".PREFIXE_TABLE."message (id, date, contenu, idExpediteur, idConv, idPhoto) VALUES (:id, :date_envoi, :contenu, :idUtilisateur, :idConversation, :photos)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':id' => $id,
            ':idConversation' => $idConversation,
            ':idUtilisateur' => $idUtilisateur,
            ':contenu' => $contenu,
            ':date_envoi' => new DateTime()->format('Y-m-d H:i:s'),
            ':photos' => isset($photos) ? $photos->getChemin() : null
        ]);
    }

    /**
     * @brief Retourne l'identifiant maximum des messages dans la base de données
     *
     * @return int L'identifiant maximum des messages
     */
    public function findIdMax(): int{
        $sql = "SELECT MAX(id) FROM " . PREFIXE_TABLE . "message";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $result = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if ($result['MAX(id)'] === null) {
            return 1;// Aucun message trouvé
        }
        return $result['MAX(id)'];
    }
}