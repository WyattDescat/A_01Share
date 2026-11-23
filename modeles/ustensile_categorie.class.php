<?php
    class Ustensile_categorie{
        private ?int $id;
        private ?string $nom;


        public function __construct(?int $id=null, ?string $nom=null){
            $this->id = $id;
            $this->nom = $nom;
        }

        

        /**
         * Get the value of nom
         */ 
        public function getNom(): ?string
        {
                return $this->nom;
        }

        /**
         * Set the value of nom
         */ 
        public function setNom(?string $nom): void
        {
                $this->nom = $nom;
        }

        /**
         * Get the value of id
         */ 
        public function getId(): ?int
        {
                return $this->id;
        }

        /**
         * Set the value of id
         */ 
        public function setId($id): void
        {
                $this->id = $id;

        }
    }