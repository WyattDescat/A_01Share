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
            $ustensiles_categorie = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
            return $ustensiles_categorie;
        }

        public function hydrate(?array $tabAssoc){
            $ustensile_categorie = new Ustensile_categorie($tabAssoc['nom']);
            return $ustensile_categorie;
        }

        public function hydrateAll(?array $tab): ?array{
            $ustensiles_categorie = [];
            foreach($tab as $tabAssoc){
                $ustensile_categorie = $this->hydrate($tabAssoc);
                $ustensiles_categorie[] = $ustensile_categorie;
            }
            return $ustensiles_categorie;
        }
    }