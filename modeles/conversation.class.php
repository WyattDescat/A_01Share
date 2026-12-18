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
    private Utilisateur $utilisateur1;
    private Utilisateur $utilisateur2;
    private Ustensile $ustensile;

    /**
     * @brief Constructeur de la classe Conversation.
     * @param integer $id Identifiant de la Conversation
     * @param Utilisateur $utilisateur1 premier Utilisateur de la Conversation
     * @param Utilisateur $utilisateur2 deuxième Utilisateur de la Conversation
     * @param Ustensile $ustensile Ustensile recherché dans la Conversation
     */
    public function __construct(int $id, Utilisateur $utilisateur1, Utilisateur $utilisateur2, Ustensile $ustensile){
        $this->id = $id;
        $this->utilisateur1 = $utilisateur1;
        $this->utilisateur2 = $utilisateur2;
        $this->ustensile = $ustensile;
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
     * @brief Retourne le premier Utilisateur
     *
     * @return Utilisateur Le premier Utilisateur de la Conversation
     */
    public function getIdUtilisateur1(): Utilisateur{
        return $this->utilisateur1;
    }

    /**
     * @brief Retourne le deuxième Utilisateur
     *
     * @return Utilisateur Le deuxième Utilisateur de la Conversation
     */
    public function getIdUtilisateur2(): Utilisateur{
        return $this->utilisateur2;
    }

    /**
     * @brief Retourne l'Ustensile recherché
     *
     * @return Ustensile L'Ustensile recherché dans la Conversation
     */
    public function getIdUstensile(): Ustensile{
        return $this->ustensile;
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
     * @brief Modifie le premier Utilisateur
     *
     * @param Utilisateur $id_utilisateur1 Le premier Utilisateur de la Conversation
     * @return void
     */
    public function setIdUtilisateur1(Utilisateur $id_utilisateur1): void{
        $this->utilisateur1 = $id_utilisateur1;
    }

    /**
     * @brief Modifie le deuxième Utilisateur
     *
     * @param Utilisateur $id_utilisateur2 Le deuxième Utilisateur de la Conversation
     * @return void
     */
    public function setIdUtilisateur2(Utilisateur $id_utilisateur2): void{
        $this->utilisateur2 = $id_utilisateur2;
    }

    /**
     * @brief Modifie l'Ustensile recherché
     *
     * @param Ustensile $idUstensile L'Ustensile recherché dans la Conversation
     * @return void
     */
    public function setIdUstensile(Ustensile $idUstensile): void{
        $this->ustensile = $idUstensile;
    }

}