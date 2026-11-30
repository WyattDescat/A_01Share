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
    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."utilisateur";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $utilisateurs = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $utilisateurs;
    }

    public function hydrate(?array $tabAssoc){
        $utilisateur = new Utilisateur($tabAssoc['id'],$tabAssoc['nom'],$tabAssoc['mdp'],$tabAssoc ['email'], null);
        
        $photoDAO = new photoDAO($this->pdo);
        $photo = $photoDAO->findPhotoById($tabAssoc['idPhoto']);
        $utilisateur->setPhotoProfil($photo);

        return $utilisateur;
    }

    public function hydrateAll(?array $tabAssoc){
        $utilisateurs = [];
        foreach($tabAssoc as $utilisateur){
            $utilisateurs[] = $this->hydrate($utilisateur);
        }
        return $utilisateurs;
    }

    public function ajoutUtilisateur(Utilisateur $utilisateur): bool{
        $sql = "INSERT INTO ".PREFIXE_TABLE."utilisateur (nom, mdp, email, idPhoto) VALUES (:nom, :mdp, :email, :idPhoto)";
        $pdoStatement = $this->pdo->prepare($sql);
        $resultat = $pdoStatement->execute([
            ':nom' => $utilisateur->getNom(),
            ':mdp' => $utilisateur->getMdp(),
            ':email' => $utilisateur->getEmail(),
            ':idPhoto' => $utilisateur->getPhotoProfil() ? $utilisateur->getPhotoProfil()->getId() : null
        ]);
        return $resultat;
    }


}