<?php
    class ustensile {
        private ?int $id;
        private ?string $nom;
        private ?string $categorie;
        // private ?int $idProprietaire;
        private ?string $photos;
        private ?float $prix;
//Il faut ajouter un utilisateur pour savoir à qui appartient l'ustensile

        public function __construct(?int $id=null, ?string $nom=null, ?string $categorie=null/*, ?int $idProprietaire=null*/, ?string $photos=null, ?float $prix=null){
            $this->id = $id;
            $this->nom = $nom;
            $this->categorie = $categorie;
            //$this->idProprietaire = $idProprietaire;
            $this->photos = $photos;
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
        public function getNom(): ?string
        {
                return $this->nom;
        }

        /**
         * Set the value of nomUstensile
         */ 
        public function setNom(?string $nom): void
        {
                $this->nom = $nom;
        }

        /**
         * Get the value of categorieUstensile
         */ 
        public function getCategorie(): ?string
        {
                return $this->categorie;
        }

        /**
         * Set the value of categorieUstensile
         */ 
        public function setCategorie(?string $categorie): void
        {
                $this->categorie = $categorie;
        }

        // /**
        //  * Get the value of idProprietaire
        //  */ 
        // public function getIdProprietaire(): ?int
        // {
        //         return $this->idProprietaire;
        // }

        // /**
        //  * Set the value of idProprietaire
        //  */ 
        // public function setIdProprietaire(?int $idProprietaire): void
        // {
        //         $this->idProprietaire = $idProprietaire;
        // }

        /**
         * Get the value of photo
         */ 
        public function getPhotos(): ?string
        {
                return $this->photos;
        }

        /**
         * Set the value of photo
         */ 
        public function setPhotos(?string $photos): void
        {
                $this->photos = $photos;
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