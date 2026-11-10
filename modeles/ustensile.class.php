<?php
    class ustensile {
        private ?int $id;
        private ?string $nomUstensile;
        private ?string $categorieUstensile;
        private ?int $idProprietaire;
        private ?string $photo;
        private ?float $prix;
//Il faut ajouter un utilisateur pour savoir à qui appartient l'ustensile

        public function __construct(?int $id=null, ?string $nomUstensile=null, ?string $categorieUstensile=null, ?int $idProprietaire=null, ?string $photo=null, ?float $prix=null){
            $this->id = $id;
            $this->nomUstensile = $nomUstensile;
            $this->categorieUstensile = $categorieUstensile;
            $this->idProprietaire = $idProprietaire;
            $this->photo = $photo;
            $this->prix = $prix;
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
        public function setId(?int $id): void
        {
                $this->id = $id;
        }

        /**
         * Get the value of nomUstensile
         */ 
        public function getNomUstensile(): ?string
        {
                return $this->nomUstensile;
        }

        /**
         * Set the value of nomUstensile
         */ 
        public function setNomUstensile(?string $nomUstensile): void
        {
                $this->nomUstensile = $nomUstensile;
        }

        /**
         * Get the value of categorieUstensile
         */ 
        public function getCategorieUstensile(): ?string
        {
                return $this->categorieUstensile;
        }

        /**
         * Set the value of categorieUstensile
         */ 
        public function setCategorieUstensile(?string $categorieUstensile): void
        {
                $this->categorieUstensile = $categorieUstensile;
        }

        /**
         * Get the value of idProprietaire
         */ 
        public function getIdProprietaire(): ?int
        {
                return $this->idProprietaire;
        }

        /**
         * Set the value of idProprietaire
         */ 
        public function setIdProprietaire(?int $idProprietaire): void
        {
                $this->idProprietaire = $idProprietaire;
        }

        /**
         * Get the value of photo
         */ 
        public function getPhoto(): ?string
        {
                return $this->photo;
        }

        /**
         * Set the value of photo
         */ 
        public function setPhoto(?string $photo): void
        {
                $this->photo = $photo;
        }

        /**
         * Get the value of prix
         */ 
        public function getPrix(): ?float
        {
                return $this->prix;
        }

        /**
         * Set the value of prix
         *
         */ 
        public function setPrix(?float $prix): void
        {
                $this->prix = $prix;
        }
    }