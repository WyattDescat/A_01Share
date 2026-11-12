<?php
    class Ustensile_categorie{
        private ?string $nom;

        public function __construct(?string $nom=null){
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
        public function setNom($nom): void
        {
                $this->nom = $nom;
        }
    }