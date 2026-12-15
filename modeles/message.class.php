<?php

class Message{
    private int $id;
    private DateTime $date;
    private ?string $contenu;
    private Utilisateur $idExpediteur;
    private Conversation $idConversation;
    private ?Photo $photos;
    

    public function __construct(int $id, Conversation $id_conversation, Utilisateur $id_utilisateur, string $contenu, string $date_envoi, ?Photo $photos = null){
        $this->id = $id;
        $this->idConversation = $id_conversation;
        $this->idExpediteur = $id_utilisateur;
        $this->contenu = $contenu;
        $this->date = new DateTime($date_envoi);
        $this->photos = $photos;
    }

    public function getId(): int{
        return $this->id;
    }

    public function getIdConversation(): Conversation{
        return $this->idConversation;
    }

    public function getIdExpediteur(): Utilisateur{
        return $this->idExpediteur;
    }

    public function getContenu(): ?string{
        return $this->contenu;
    }

    public function getDateEnvoi(): DateTime{
        return $this->date;
    }

    public function getPhotos(): ?Photo{
        return $this->photos;
    }

    public function setId(int $id): void{
        $this->id = $id;
    }

    public function setIdConversation(Conversation $id_conversation): void{
        $this->idConversation = $id_conversation;
    }

    public function setIdExpediteur(Utilisateur $id_utilisateur): void{
        $this->idExpediteur = $id_utilisateur;
    }

    public function setContenu(?string $contenu): void{
        $this->contenu = $contenu;
    }

    public function setDateEnvoi(DateTime $date_envoi): void{
        $this->date = $date_envoi;
    }

    public function setPhotos(?Photo $photos): void{
        $this->photos = $photos;
    }

}