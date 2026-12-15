<?php
/**
 * @file    ustensile.class.php
 * @author  Erwin Boyrie
 * @brief   Définit une classe permettant de représenter un Ustensile avec
 *          sa Categorie et sa Photo.
 * @date    10/11/2026
 */


/**
 * @brief Classe Ustensile pour représenter un ustensile de cuisine
 *
 * @details Cette classe permet de gérer les informations d'un ustensile, telles que
 * l'identifiant, le nom, la description, le prix, l'état et l'identifiant de la catégorie.
 *
 * La catégorie est représentée par un identifiant qui nous permet de faire un lien vers 
 * un objet Ustensile_categorie,la photo est représentée par un objet Photo et 
 * l'auteur est représenté par un objet Utilisateur.
 * 
 */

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

        /**
         * @brief Constructeur de la classe Ustensile
         *
         * @param ?int $id
         * @param ?string $nom
         * @param ?float $prix
         * @param ?string $etat
         * @param ?Ustensile_categorie $categorie
         * @param ?Photo $photos
         * @param ?string $description
         */
        public function __construct(?int $id=null, ?string $nom=null, ?float $prix=null, ?string $etat=null /*, ?int $idProprietaire=null*/, ?Ustensile_categorie $categorie=null, ?Photo $photos=null, ?string $description=null){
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
         * @brief Retourne l'identifiant de l'Ustensile
         * 
         * @return integer L'identifiant de l'Ustensile
         */
        public function getId(): ?int   
        {
                return $this->id;
        }

        /**
         * @brief Définit l'identifiant de l'Ustensile
         *
         * @param ?int $id L'identifiant de l'Ustensile
         * @return void
         */
        public function setId(?int $id): void
        {
                $this->id = $id;
        }

        /**
         * @brief Retourne le nom de l'Ustensile
         *
         * @return string Le nom de l'Ustensile
         */
        public function getNom(): ?string
        {
                return $this->nom;
        }

        /**
         * @brief Définit le nom de l'Ustensile
         *
         * @param string $nom Le nom de l'Ustensile
         * @return void
         */
        public function setNom(?string $nom): void
        {
                $this->nom = $nom;
        }

        /**
         * @brief Retourne la description de l'Ustensile
         *
         * @return string|null La description de l'Ustensile
         */
        public function getDescription(): ?string
        {
                return $this->description;
        }

        /**
         * @brief Définit la description de l'Ustensile
         *
         * @param string|null $description La description de l'Ustensile
         * @return void
         */
        public function setDescription(?string $description): void
        {
                $this->description = $description;
        }

        /**
         * Get the value of categorieUstensile
         *
         * @brief Retourne la catégorie de l'Ustensile
         *
         * @return Ustensile_categorie|null La catégorie de l'Ustensile
         */
        public function getCategorie(): ?Ustensile_categorie
        {
                return $this->categorie;
        }

        /**
         * @brief Définit la catégorie de l'Ustensile
         *
         * @param Ustensile_categorie|null $categorie La catégorie de l'Ustensile
         * @return void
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
         * @brief Retourne les photos de l'Ustensile
         *
         * @return Photo|null Les photos de l'Ustensile
         */
        public function getPhotos(): ?Photo
        {
                return $this->Photos;
        }

        /**
         * @brief Définit les photos de l'Ustensile
         *
         * @param Photo|null $photos Les photos de l'Ustensile
         * @return void
         */
        public function setPhotos(?Photo $photos): void
        {
                $this->Photos = $photos;
        }

        /**
         * @brief Retourne le prix de l'Ustensile
         *
         * @return float|null Le prix de l'Ustensile
         */
        public function getPrix(): ?float
        {
                return $this->prix;
        }

        /**
         * @brief Définit le prix de l'Ustensile
         *
         * @param float|null $prix Le prix de l'Ustensile
         * @return void
         */
        public function setPrix(?float $prix): void
        {
                $this->prix = $prix;
        }

        /**
         * @brief Retourne l'état de l'Ustensile
         *
         * @return string L'état de l'Ustensile
         */
        public function getEtat(): ?string
        {
                return $this->etat;
        }

        /**
        * @brief Modifie l'état de l'Ustensile
        *
        * @param string $etat l'état de l'Ustensile
        * @return void
        */
        public function setEtat(?string $etat): void
        {
                $this->etat = $etat;
        }
           
    }