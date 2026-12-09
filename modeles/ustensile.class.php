<?php
    class ustensile {
        private ?int $id;
        private ?string $nom;
        private ?string $description;
        private ?float $prix;
        private ?string $etat;
        private ?Ustensile_categorie $categorie;
        // private ?int $idProprietaire;
        private ?Photo $Photos;
        

//Il faut ajouter un utilisateur pour savoir à qui appartient l'ustensile

        public function __construct(?int $id=null, ?string $nom=null, ?string $description=null, ?float $prix=null, ?string $etat=null /*, ?int $idProprietaire=null*/, ?Ustensile_categorie $categorie=null, ?Photo $photos=null){
            $this->id = $id;
            $this->nom = $nom;
            $this->description = $description;
            $this->categorie = $categorie;
            //$this->idProprietaire = $idProprietaire;
            $this->Photos = $photos;
            $this->prix = $prix;
            $this->etat = $etat;
            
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
         * Get the value of description
         */
        public function getDescription(): ?string
        {
                return $this->description;
        }

        /**
         * Set the value of description
         *
         */
        public function setDescription(?string $description): void
        {
                $this->description = $description;
        }

        /**
         * Get the value of categorieUstensile
         */ 
        public function getCategorie(): ?Ustensile_categorie
        {
                return $this->categorie;
        }

        /**
         * Set the value of categorieUstensile
         */ 
        public function setCategorie(?Ustensile_categorie $categorie): void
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
        public function getPhotos(): ?Photo
        {
                return $this->Photos;
        }

        /**
         * Set the value of photo
         */ 
        public function setPhotos(?Photo $photos): void
        {
                $this->Photos = $photos;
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

        /**
         * Get the value of etat
         */
        public function getEtat(): ?string
        {
                return $this->etat;
        }

        /**
         * Set the value of etat
         *
         */
        public function setEtat(?string $etat): void
        {
                $this->etat = $etat;
        }
        
        
        
    }