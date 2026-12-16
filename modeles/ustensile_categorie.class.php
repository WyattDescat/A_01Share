<?php
/**
 * @file    ustensile_categorie.class.php
 * @author  Erwin Boyrie
 * @brief   Définit une classe permettant de représenter une Ustensile_categorie avec
 *          son identifiant et son nom.
 * @date    10/11/2026
 */

/**
 * @brief Classe Ustensile_categorie pour représenter une catégorie d'ustensile
 *
 * @details Cette classe permet de gérer les informations d'une catégorie d'ustensile, telles que
 * l'identifiant et le nom.
 * 
 * La catégorie est représentée par un identifiant qui nous permet de faire un lien vers 
 * un objet Ustensile_categorie et l'auteur est représenté par un objet Utilisateur.
 * 
 */
    class Ustensile_categorie{
        private ?int $id;
        private ?string $nom;

        /**
         * @brief Constructeur de la classe Ustensile_categorie
         *
         * @param ?int $id
         * @param ?string $nom
         */
        public function __construct(?int $id=null, ?string $nom=null){
            $this->id = $id;
            $this->nom = $nom;
        }

        /**
         * @brief Retourne l'identifiant de l'Ustensile_categorie
         * 
         * @return string L'identifiant de l'Ustensile_categorie
         */
        public function getNom(): ?string
        {
                return $this->nom;
        }

        /**
         * @brief Définit le nom de l'Ustensile_categorie
         *
         * @param ?string $nom Le nom de l'Ustensile_categorie
         * @return void
         */
        public function setNom(?string $nom): void
        {
                $this->nom = $nom;
        }

        /**
         * @brief Retourne l'identifiant de l'Ustensile_categorie
         *
         * @return integer L'identifiant de l'Ustensile_categorie
         */
        public function getId(): ?int
        {
                return $this->id;
        }

        /**
         * @brief Définit l'identifiant de l'Ustensile_categorie
         * 
         * @param integer $id L'identifiant de l'Ustensile_categorie
         */
        public function setId(?int $id): void
        {
                $this->id = $id;
        }
    }