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

        public function findAll(){
            $sql = "SELECT * FROM ".PREFIXE_TABLE."ustensile_categorie";
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute();
            $ustensile_categorie = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
            return $ustensile_categorie;
        }

        public function hydrate(?array $tabAssoc){
            $ustensile_categorie = new Ustensile_categorie($tabAssoc['id'], $tabAssoc['nom']);
            return $ustensile_categorie;
        }

        public function hydrateAll(?array $tab): ?array{
            $ustensile_categories = [];
            foreach($tab as $tabAssoc){
                $ustensile_categorie = $this->hydrate($tabAssoc);
                $ustensile_categories[] = $ustensile_categorie;
            }
            return $ustensile_categories;
        }
    }