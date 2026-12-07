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

    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."utilisateur";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $utilisateurs = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $utilisateurs;
    }

    public function hydrate(?array $tabAssoc){
        $utilisateur = new Utilisateur($tabAssoc['id'],$tabAssoc['nom'],$tabAssoc['mdp'],$tabAssoc ['email'], $tabAssoc['cheminPhotoProfil']);
<<<<<<< HEAD
=======
        
        // $photoDAO = new photoDAO($this->pdo);
        // $photo = $photoDAO->findPhotoById($tabAssoc['idPhoto']);
        // $utilisateur->setPhotoProfil($photo);

>>>>>>> 9e0b317 (Ajout de la page Se Connecter : connexion fonctionnelle (Alertes non fonctionnelles))
        return $utilisateur;
    }

    public function hydrateAll(?array $tabAssoc){
        $utilisateurs = [];
        foreach($tabAssoc as $utilisateur){
            $utilisateurs[] = $this->hydrate($utilisateur);
        }
        return $utilisateurs;
    }

<<<<<<< HEAD
    public function insert(Utilisateur $utilisateur): bool{
        
        $sql = "INSERT INTO ".PREFIXE_TABLE."utilisateur (nom, mdp, email, cheminPhotoProfil,dateCreation) VALUES (:nom, :mdp, :email, :cheminPhotoProfil, SYSDATE())";
        
=======
    public function ajoutUtilisateur(Utilisateur $utilisateur): bool{
        $sql = "INSERT INTO ".PREFIXE_TABLE."utilisateur (nom, mdp, email, cheminPhotoProfil) VALUES (:nom, :mdp, :email, :cheminPhotoProfil)";
>>>>>>> 9e0b317 (Ajout de la page Se Connecter : connexion fonctionnelle (Alertes non fonctionnelles))
        $pdoStatement = $this->pdo->prepare($sql);
        $resultat = $pdoStatement->execute([
            ':nom' => $utilisateur->getNom(),
            ':mdp' => $utilisateur->getMdp(),
            ':email' => $utilisateur->getEmail(),
<<<<<<< HEAD
            ':cheminPhotoProfil' => $utilisateur->getPhotoProfil()
=======
            ':cheminPhotoProfil' => $utilisateur->getPhotoProfil() ? $utilisateur->getPhotoProfil()->getId() : null
>>>>>>> 9e0b317 (Ajout de la page Se Connecter : connexion fonctionnelle (Alertes non fonctionnelles))
        ]);
 
        return $resultat;
    }
}