<?php
class UtilisateurDao{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo=null){
        $this->pdo = $pdo;
    }

    /**
     * Get the value of pdo
     */ 
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * Set the value of pdo
     *
     */ 
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    public function find(int $id): ?Utilisateur{// Méthode pour trouver un utilisateur par son ID
        $sql = "SELECT * FROM ".PREFIXE_TABLE."utilisateur WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $id]);
        $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($tabAssoc){// Si un utilisateur est trouvé, on retourne un objet Utilisateur
            return $this->hydrate($tabAssoc);
        } else {
            return null;
        }
    }

    public function findByEmail(string $email) : ?Utilisateur {
        $sql = "SELECT * FROM ".PREFIXE_TABLE."utilisateur WHERE email = :email";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($tabAssoc){// Si un utilisateur est trouvé, on retourne un objet Utilisateur
            return $this->hydrate($tabAssoc);
        } else {
            return null;
        }
    }
    public function findByNom(string $nom) : ?Utilisateur {
        $sql = "SELECT * FROM ".PREFIXE_TABLE."utilisateur WHERE nom = :nom";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':nom' => $nom]);
        $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($tabAssoc){// Si un utilisateur est trouvé, on retourne un objet Utilisateur
            return $this->hydrate($tabAssoc);
        } else {
            return null;
        }
    }

    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."utilisateur";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $utilisateurs = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $utilisateurs;
    }

    public function hydrate(?array $tabAssoc){
        $utilisateur = new Utilisateur($tabAssoc['id'],$tabAssoc['nom'],$tabAssoc['mdp'],$tabAssoc ['email'], $tabAssoc['cheminPhotoProfil']);
        return $utilisateur;
    }

    public function hydrateAll(?array $tabAssoc){
        $utilisateurs = [];
        foreach($tabAssoc as $utilisateur){
            $utilisateurs[] = $this->hydrate($utilisateur);
        }
        return $utilisateurs;
    }

    public function insert(Utilisateur $utilisateur): bool{
        
        $sql = "INSERT INTO ".PREFIXE_TABLE."utilisateur (nom, mdp, email, cheminPhotoProfil,dateCreation) VALUES (:nom, :mdp, :email, :cheminPhotoProfil, SYSDATE())";
        
        $pdoStatement = $this->pdo->prepare($sql);
        $resultat = $pdoStatement->execute([
            ':nom' => $utilisateur->getNom(),
            ':mdp' => $utilisateur->getMdp(),
            ':email' => $utilisateur->getEmail(),
            ':cheminPhotoProfil' => $utilisateur->getPhotoProfil()
        ]);
 
        return $resultat;
    }

    /**
     * Tente l'authentification de l'utilisateur.
     * 
     * Elle teste l'existence de l'utilisateur dans la base de données
     * et vérifie la correspondance du mot de passe
     *  
     * @param Utilisateur $utilisateur
     * @return boolean
     */
    public function authentification(Utilisateur $utilisateur): bool {
        // Tester la présence
        if ($this->findByEmail($utilisateur->getEmail()) == $utilisateur) {
            # TRUE
        } else {
            throw new Exception("utilisateur_introuvable");
        }

        // Tester la désactivation

        // Tester le mot de passe

        return true;
    }
}