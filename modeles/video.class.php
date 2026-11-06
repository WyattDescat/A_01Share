<?php

class Video {
    private int|null $id;
    private ?string $libelle;
    private ?string $cheminAcces;
    private ?int $nbVus;


    public function __construct(?int $id=null, ?string $libelle=null, ?string $cheminAcces=null, ?int $nbVus=null){
        $this->id = $id;
        $this->libelle = $libelle;
    }
}