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
        $sql = "SELECT * FROM ".PREFIXE_TABLE."message WHERE idConversation = :idConversation ORDER BY date_envoi ASC";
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

    public function ajouterMessage(int $idConversation, int $idUtilisateur, ?string $contenu, ?Photo $photos): void {
        $sql = "INSERT INTO ".PREFIXE_TABLE."message (idConversation, idUtilisateur, contenu, date_envoi, photos) VALUES (:idConversation, :idUtilisateur, :contenu, :date_envoi, :photos)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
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