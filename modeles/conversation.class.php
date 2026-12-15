<?php
/**
 * @file    conversation.class.php
 * @author  Wyatt Descat
 * @brief   Définit une classe permettant de représenter une Conversation avec
 *          ses Utilisateurs et ses Messages.
 * @date    15/12/2026
 */


/**
 * @brief Classe Conversation pour représenter une conversation avec
 *          ses Utilisateurs en fonction de l'ustensile recherché.
 *
 * @details Cette classe permet de gérer les informations d'une conversation, telles que
 * l'identifiant, les identifiants des utilisateurs participants, et l'identifiant de l'ustensile recherché.
 * 
 */

class Conversation{
    private int $id;
    private Utilisateur $idUtilisateur1;
    private Utilisateur $idUtilisateur2;
    private Ustensile $idUstensile;

    /**
     * @brief Constructeur de la classe Conversation.
     * @param integer $id Identifiant de la Conversation
     * @param Utilisateur $id_utilisateur1 identifiant du premier Utilisateur
     * @param Utilisateur $id_utilisateur2 identifiant du deuxième Utilisateur
     * @param Ustensile $idUstensile identifiant de l'Ustensile recherché
     */
    public function __construct(int $id, Utilisateur $id_utilisateur1, Utilisateur $id_utilisateur2, Ustensile $idUstensile){
        $this->id = $id;
        $this->idUtilisateur1 = $id_utilisateur1;
        $this->idUtilisateur2 = $id_utilisateur2;
        $this->idUstensile = $idUstensile;
    }

    /**
     * @brief Retourne l'identifiant de la Conversation
     *
     * @return integer L'identifiant de la Conversation
     */
    public function getId(): int{
        return $this->id;
    }

    /**
     * @brief Retourne l'identifiant du premier Utilisateur
     *
     * @return Utilisateur L'identifiant du premier Utilisateur
     */
    public function getIdUtilisateur1(): Utilisateur{
        return $this->idUtilisateur1;
    }

    /**
     * @brief Retourne l'identifiant du deuxième Utilisateur
     *
     * @return Utilisateur L'identifiant du deuxième Utilisateur
     */
    public function getIdUtilisateur2(): Utilisateur{
        return $this->idUtilisateur2;
    }

    /**
     * @brief Retourne l'identifiant de l'Ustensile recherché
     *
     * @return Ustensile L'identifiant de l'Ustensile recherché
     */
    public function getIdUstensile(): Ustensile{
        return $this->idUstensile;
    }

    /**
     * @brief Modifie l'identifiant de la Conversation
     *
     * @param integer $id L'identifiant de la Conversation
     * @return void
     */
    public function setId(int $id): void{
        $this->id = $id;
    }

    /**
     * @brief Modifie l'identifiant du premier Utilisateur
     *
     * @param Utilisateur $id_utilisateur1 L'identifiant du premier Utilisateur
     * @return void
     */
    public function setIdUtilisateur1(Utilisateur $id_utilisateur1): void{
        $this->idUtilisateur1 = $id_utilisateur1;
    }

    /**
     * @brief Modifie l'identifiant du deuxième Utilisateur
     *
     * @param Utilisateur $id_utilisateur2 L'identifiant du deuxième Utilisateur
     * @return void
     */
    public function setIdUtilisateur2(Utilisateur $id_utilisateur2): void{
        $this->idUtilisateur2 = $id_utilisateur2;
    }

    /**
     * @brief Modifie l'identifiant de l'Ustensile recherché
     *
     * @param Ustensile $idUstensile L'identifiant de l'Ustensile recherché
     * @return void
     */
    public function setIdUstensile(Ustensile $idUstensile): void{
        $this->idUstensile = $idUstensile;
    }

}