<?php

class ConversationDao {
    
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }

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