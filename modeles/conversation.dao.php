<?php

class ConversationDao {
    
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }

    public function find(int $id): ?Conversation {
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

    public function newConversation(int $id_utilisateur1, int $id_utilisateur2, int $idUstensile): void {
        $sql = "INSERT INTO ".PREFIXE_TABLE."conversation (id_utilisateur1, id_utilisateur2, idUstensile) VALUES (:id_utilisateur1, :id_utilisateur2, :idUstensile)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':id_utilisateur1' => $id_utilisateur1,
            ':id_utilisateur2' => $id_utilisateur2,
            ':idUstensile' => $idUstensile
        ]);
    }
}