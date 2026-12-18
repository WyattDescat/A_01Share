<?php
/**
 * @file    utilisateur.dao.php
 * @author Erwin Boyrie
 * @brief   Définit une classe permettant de gérer les opérations sur les Utilisateur.
 * @date    14/12/2026
 */


/**
 * @brief Classe UtilisateurDao pour intéragir avec la table d'Utilisateur de la base de donnée 
 * 
 * @details Cette classe permet de gérer les opérations sur les Utilisateur, telles que 
 * la création, la lecture, la mise à jour et la suppression d'Utilisateur dans la base de données.
 * 
 * 
 */
class UtilisateurDao{
    private ?PDO $pdo;

    /**
     * @brief
     * @param PDO|null $pdo
     */
    public function __construct(?PDO $pdo=null){
        $this->pdo = $pdo;
    }

    /**
     * @brief Retourne l'objet PDO
     * 
     * @return PDO|null L'objet PDO
     */ 
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * Set the value of pdo
     * @brief Définit la valeur de l'objet PDO
     * @param PDO|null $pdo
     * @return void
     */
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    /**
     * @brief Trouve un utilisateur par son identifiant
     *
     * @param integer $id L'identifiant de l'utilisateur à trouver
     * @return Utilisateur|null L'objet Utilisateur correspondant à l'identifiant, ou null si aucun utilisateur n'est trouvé
     */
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

    /**
     * @brief Trouve un utilisateur par son email
     *
     * @param string $email L'email de l'utilisateur à trouver
     * @return Utilisateur|null L'objet Utilisateur correspondant à l'email, ou null si aucun utilisateur n'est trouvé
     */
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
    /**
     * @brief Trouve un utilisateur par son nom
     *
     * @param string $nom Le nom de l'utilisateur à trouver
     * @return Utilisateur|null L'objet Utilisateur correspondant au nom, ou null si aucun utilisateur n'est trouvé
     */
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

    /**
     * @brief Retourne tous les utilisateurs
     *
     * @return array L'ensemble des objets Utilisateur
     */
    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."utilisateur";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $utilisateurs = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $utilisateurs;
    }

    /**
     * @brief Crée un objet Utilisateur à partir d'un tableau associatif
     *
     * @param array|null $tabAssoc Le tableau associatif contenant les données de l'utilisateur
     * @return Utilisateur L'objet Utilisateur créé
     */
    public function hydrate(?array $tabAssoc){
        $utilisateur = new Utilisateur($tabAssoc['id'],$tabAssoc['nom'],$tabAssoc['mdp'],$tabAssoc ['email'], $tabAssoc['cheminPhotoProfil'], $tabAssoc['dateCreation'],$tabAssoc['tentatives_echouees'],$tabAssoc['date_dernier_echec_connexion'],$tabAssoc['statut_compte'],$tabAssoc['role']);
        return $utilisateur;
    }

    /**
     * @brief Crée un tableau d'objets Utilisateur à partir d'un tableau associatif
     *
     * @param array|null $tabAssoc Le tableau associatif contenant les données des utilisateurs
     * @return array L'ensemble des objets Utilisateur créés
     */
    public function hydrateAll(?array $tabAssoc){
        $utilisateurs = [];
        foreach($tabAssoc as $utilisateur){
            $utilisateurs[] = $this->hydrate($utilisateur);
        }
        return $utilisateurs;
    }

    /**
     * @brief Insère un nouvel utilisateur dans la base de données
     *
     * @param Utilisateur $utilisateur L'objet Utilisateur à insérer
     * @return boolean TRUE si l'insertion a réussi, FALSE sinon
     */
    public function insert(Utilisateur $utilisateur): bool{
        
        $sql = "INSERT INTO ".PREFIXE_TABLE."utilisateur (nom, mdp, email, cheminPhotoProfil,dateCreation,tentatives_echouees,date_dernier_echec_connexion,statut_compte,role)
                                             VALUES (:nom, :mdp, :email, :cheminPhotoProfil,SYSDATE(),0,NULL,'actif','user')";
        var_dump($sql);
        
        $pdoStatement = $this->pdo->prepare($sql);
        $resultat = $pdoStatement->execute([
            ':nom' => $utilisateur->getNom(),
            ':mdp' => $utilisateur->getMdp(),
            ':email' => $utilisateur->getEmail(),
            ':cheminPhotoProfil' => $utilisateur->getPhotoProfil(),
        ]);
        var_dump($resultat);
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

    /**
     * @brief Met à jour les informations d'un utilisateur dans la base de données
     * 
     * @param Utilisateur $utilisateur L'objet Utilisateur contenant les nouvelles informations à mettre à jour
     * @return bool TRUE si la mise à jour a réussi, FALSE sinon
     */
    public function update(Utilisateur $utilisateur): bool{
        $sql = "UPDATE ".PREFIXE_TABLE."utilisateur 
                SET nom = :nom, 
                    mdp = :mdp, 
                    email = :email, 
                    cheminPhotoProfil = :cheminPhotoProfil 
                WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $resultat = $pdoStatement->execute([
            ':nom' => $utilisateur->getNom(),
            ':mdp' => $utilisateur->getMdp(),
            ':email' => $utilisateur->getEmail(),
            ':cheminPhotoProfil' => $utilisateur->getPhotoProfil(),
            ':id' => $utilisateur->getId()
        ]);
        return $resultat;
    }
}