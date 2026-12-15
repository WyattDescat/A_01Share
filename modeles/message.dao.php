<?php

class MessageDao {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }

    public function findAllByConversationId(Conversation $idConversation): array {
        $sql = "SELECT * FROM ".PREFIXE_TABLE."message WHERE idConversation = :idConversation ORDER BY date_envoi ASC";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':idConversation' => $idConversation->getId()]);
        $tabAssoc = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        $messages = [];
        foreach ($tabAssoc as $row) {
            $messages[] = $this->hydrate($row);
        }
        return $messages;
    }

    public function hydrate(?array $tabAssoc): ?Message {
        if ($tabAssoc) {
            return new Message(
                $tabAssoc['id'],
                $tabAssoc['idConversation'],
                $tabAssoc['idUtilisateur'],
                isset($tabAssoc['contenu']) ? $tabAssoc['contenu'] : null,
                $tabAssoc['date_envoi'],
                isset($tabAssoc['photos']) ? new Photo($tabAssoc['photos']) : null
            );
        }
        return null;
    }

    public function ajouterMessage(Conversation $idConversation, Utilisateur $idUtilisateur, ?string $contenu, ?Photo $photos): void {
        $sql = "INSERT INTO ".PREFIXE_TABLE."message (idConversation, idUtilisateur, contenu, date_envoi, photos) VALUES (:idConversation, :idUtilisateur, :contenu, :date_envoi, :photos)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':idConversation' => $idConversation->getId(),
            ':idUtilisateur' => $idUtilisateur->getId(),
            ':contenu' => $contenu,
            ':date_envoi' => new DateTime()->format('Y-m-d H:i:s'),
            ':photos' => isset($photos) ? $photos->getChemin() : null
        ]);
    }
}