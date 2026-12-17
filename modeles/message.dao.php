<?php

class MessageDao {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }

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