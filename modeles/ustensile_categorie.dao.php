<?php
    class Ustensile_categorieDAO{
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

        public function findAll(){// Méthode pour récupérer toutes les catégories d'ustensiles de la base de données
            $sql = "SELECT * FROM ".PREFIXE_TABLE."ustensile_categorie";
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute();
            $ustensile_categorie = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
            return $ustensile_categorie;
        }

        public function hydrate(?array $tabAssoc){// Méthode pour hydrater un objet Ustensile_categorie à partir d'un tableau associatif
            $ustensile_categorie = new Ustensile_categorie($tabAssoc['id'], $tabAssoc['nom']);
            return $ustensile_categorie;
        }

        public function hydrateAll(?array $tab): ?array{// Méthode pour hydrater un tableau d'objets Ustensile_categorie à partir d'un tableau associatif
            $ustensile_categories = [];
            foreach($tab as $tabAssoc){
                $ustensile_categorie = $this->hydrate($tabAssoc);
                $ustensile_categories[] = $ustensile_categorie;
            }
            return $ustensile_categories;
        }
        public function findCategorieByName(string $nom): ?Ustensile_categorie{// Méthode pour trouver une catégorie d'ustensile par son nom
            $sql = "SELECT * FROM ".PREFIXE_TABLE."ustensile_categorie WHERE nom = :nom";
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute([':nom' => $nom]);
            $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
            if($tabAssoc){// Si une catégorie est trouvée, on retourne un objet Ustensile_categorie
                return $this->hydrate($tabAssoc);
            } else {
                return null;
            }
        }
        
        
        public function findCategorieById(int $id): ?Ustensile_categorie{// Méthode pour trouver une catégorie d'ustensile par son ID
            $sql = "SELECT * FROM ".PREFIXE_TABLE."ustensile_categorie WHERE id = :id";
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute([':id' => $id]);
            $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
            if($tabAssoc){// Si une catégorie est trouvée, on retourne un objet Ustensile_categorie
                return $this->hydrate($tabAssoc);
            } else {
                return null;
            }
        }
    }