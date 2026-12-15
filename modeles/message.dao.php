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
        $sql = "SELECT * FROM ".PREFIXE_TABLE."message WHERE id_conversation = :id_conversation ORDER BY date_envoi ASC";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id_conversation' => $idConversation->getId()]);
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
                $tabAssoc['id_conversation'],
                $tabAssoc['id_utilisateur'],
                isset($tabAssoc['contenu']) ? $tabAssoc['contenu'] : null,
                $tabAssoc['date_envoi'],
                isset($tabAssoc['photos']) ? new Photo($tabAssoc['photos']) : null
            );
        }
        return null;
    }
}