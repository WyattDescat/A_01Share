<?php

/**
 * @file    message.class.php
 * @author  Wyatt Descat
 * @brief   Définit une classe permettant de représenter un Message avec
 *          son Utilisateur et sa Conversation.
 * @date    18/12/2026
 */


/**
 * @brief Classe Message pour représenter un message avec
 *          son Utilisateur et sa Conversation.
 *
 * @details Cette classe permet de gérer les informations d'un message, telles que
 * l'identifiant, le contenu, la date d'envoi, l'identifiant de l'expéditeur, l'identifiant de la conversation,
 * et les photos associées.
 * 
 */

class Message{
    private int $id;
    private DateTime $date;
    private ?string $contenu;
    private Utilisateur $idExpediteur;
    private Conversation $idConversation;
    private ?Photo $photos;
    
/**
     * @brief Constructeur de la classe Message.
     * @param integer $id Identifiant du Message
     * @param string $date_envoi Date d'envoi du Message
     * @param string|null $contenu Contenu du Message
     * @param Utilisateur $utilisateur l'expéditeur du Message
     * @param Conversation $conversation la Conversation associée au Message
     * @param Photo|null $photos Photos associées au Message
     */
    public function __construct(int $id, string $date_envoi, string $contenu, Utilisateur $utilisateur, Conversation $conversation, ?Photo $photos = null){
        $this->id = $id;
        $this->date = new DateTime($date_envoi);
        $this->contenu = $contenu;
        $this->idExpediteur = $utilisateur;
        $this->idConversation = $conversation;
        $this->photos = $photos;
    }

    /**
     * @brief Retourne l'identifiant du Message
     *
     * @return integer L'identifiant du Message
     */
    public function getId(): int{
        return $this->id;
    }

    /**
     * @brief Retourne la Conversation associée au Message
     *
     * @return Conversation La Conversation associée au Message
     */
    public function getIdConversation(): Conversation{
        return $this->idConversation;
    }

    /**
     * @brief Retourne l'Utilisateur qui est l'expéditeur du Message
     *
     * @return Utilisateur L'Utilisateur qui est l'expéditeur du Message
     */
    public function getIdExpediteur(): Utilisateur{
        return $this->idExpediteur;
    }

    /**
     * @brief Retourne le contenu du Message
     *
     * @return string|null Le contenu du Message
     */
    public function getContenu(): ?string{
        return $this->contenu;
    }

    /**
     * @brief Retourne la date d'envoi du Message
     *
     * @return DateTime La date d'envoi du Message
     */
    public function getDateEnvoi(): DateTime{
        return $this->date;
    }

    /**
     * @brief Retourne les photos associées au Message
     *
     * @return Photo|null Les photos associées au Message
     */
    public function getPhotos(): ?Photo{
        return $this->photos;
    }

    /**
     * @brief Modifie l'identifiant du Message
     *
     * @param integer $id L'identifiant du Message
     * @return void
     */
    public function setId(int $id): void{
        $this->id = $id;
    }

    /**
     * @brief Modifie la Conversation associée au Message
     *
     * @param Conversation $conversation La Conversation associée au Message
     * @return void
     */
    public function setIdConversation(Conversation $conversation): void{
        $this->idConversation = $conversation;
    }

    /**
     * @brief Modifie l'identifiant de l'Utilisateur
     *
     * @param Utilisateur $utilisateur L'Utilisateur qui est l'expéditeur du Message
     * @return void
     */
    public function setIdExpediteur(Utilisateur $utilisateur): void{
        $this->idExpediteur = $utilisateur;
    }

    /**
     * @brief Modifie le contenu du Message
     *
     * @param string|null $contenu Le contenu du Message
     * @return void
     */
    public function setContenu(?string $contenu): void{
        $this->contenu = $contenu;
    }

    /**
     * @brief Modifie la date d'envoi du Message
     *
     * @param DateTime $date_envoi La date d'envoi du Message
     * @return void
     */
    public function setDateEnvoi(DateTime $date_envoi): void{
        $this->date = $date_envoi;
    }

    /**
     * @brief Modifie les photos associées au Message
     *
     * @param Photo|null $photos Les photos associées au Message
     * @return void
     */
    public function setPhotos(?Photo $photos): void{
        $this->photos = $photos;
    }

}