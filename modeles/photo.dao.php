<?php 
    class photoDAO{
        
        private PDO $pdo;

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
        public function setPdo(?PDO $pdo): void // On définit la valeur de l'attribut pdo
        {
                $this->pdo = $pdo;
        }

        public function findAll(){// Méthode pour récupérer toutes les photos de la base de données
            $sql = "SELECT * FROM ".PREFIXE_TABLE."photo";
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute();
            $photos = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
            return $photos;
        }

        public function hydrate(?array $tabAssoc){// Méthode pour hydrater un objet photo à partir d'un tableau associatif
            $photo = new photo($tabAssoc['id'], $tabAssoc['chemin']);
            return $photo;
        }

        public function hydrateAll(?array $tab): ?array{ // Méthode pour hydrater un tableau d'objets photo à partir d'un tableau associatif
            $photos = [];
            foreach($tab as $tabAssoc){
                $photo = $this->hydrate($tabAssoc);
                $photos[] = $photo;
            }
            return $photos;
        }

        public function ajoutPhoto(photo $photo){
            $sql = "INSERT INTO " . PREFIXE_TABLE . "photo (chemin) VALUES (:chemin)";
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute([
                ':chemin' => $photo->getChemin() // On insère le chemin de la photo dans la base de données 
            ]);
            // Récupérer l'ID généré par la base de données et le définir dans l'objet photo
            $photo->setId((int) $this->pdo->lastInsertId());
        }
        public function findPhotoByChemin(string $chemin): ?photo{ // Méthode pour trouver une photo par son chemin
            $sql = "SELECT * FROM " . PREFIXE_TABLE . "photo WHERE chemin = :chemin";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':chemin' => $chemin]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result) { // Si une photo est trouvée, on retourne un objet photo
                return new photo($result['id'], $result['chemin']);
            }
            return null;
        }

        public function findPhotoById(int $id): ?photo{ // Méthode pour trouver une photo par son ID
            $sql = "SELECT * FROM " . PREFIXE_TABLE . "photo WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC); // 
            if ($result) { // Si une photo est trouvée, on retourne un objet photo
                return new photo($result['id'], $result['chemin']);
            }
            return null;
        }
    }