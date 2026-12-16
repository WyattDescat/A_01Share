<?php
/**
 * @file    video_categorie.class.php
 * @author  Wyatt Descat
 * @brief   Définit une classe permettant de représenter une VideoCategorie avec
 *          son identifiant et son libellé.
 * @date    03/12/2026
 */


/**
 * @brief Classe VideoCategorie pour représenter une catégorie de vidéos
 *
 * @details Cette classe permet de gérer les informations d'une catégorie de vidéos, telles que
 * l'identifiant et le libellé.
 *
 * La catégorie est représentée par un identifiant unique et un libellé.
 * 
 */

class VideoCategorie {
    private ?int $id;
    private ?string $libelle;

    /**
     * @brief Constructeur de la classe VideoCategorie
     *
     * @param int|null $id L'identifiant de la catégorie
     * @param string|null $libelle Le libellé de la catégorie
     */
    public function __construct(?int $id=null, ?string $libelle=null){
        $this->id = $id;
        $this->libelle = $libelle;
    }

    /**
     * @brief Retourne l'identifiant de la VideoCategorie
     *
     * @return integer L'identifiant de la VideoCategorie
     */ 
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @brief Modifie l'identifiant de la VideoCategorie
     *
     * @param integer $id l'identifiant de la VideoCategorie
     * @return void
     */ 
    public function setId(?int $id): void
    {
        $this->id = $id;

    }

    /**
     * @brief Retourne le libellé de la VideoCategorie
     *
     * @return string Le libellé de la VideoCategorie
     */ 
    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    /**
     * @brief Modifie le libellé de la VideoCategorie
     *
     * @param string $libelle Le libellé de la VideoCategorie
     * @return void
     */ 
    public function setLibelle(?string $libelle): void
    {
        $this->libelle = $libelle;

    }
    
}