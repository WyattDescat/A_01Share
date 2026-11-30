<?php

class VideoCategorieDao {
    private ?PDO $pdo;

    public function __construct(?PDO $pdo=null){
        $this->pdo = $pdo;
    }

    

    /**
     * Get the value of pdo
     */ 
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * Set the value of pdo
     *
     */ 
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    public function findId(?string $libelle): ?array{
        $sql = "SELECT id FROM ".PREFIXE_TABLE."video_categorie WHERE libelle= :libelle";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("libelle"=>$libelle));
        $video_categorie = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        return $video_categorie;
    }

    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."video_categorie";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $video_categorie = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $video_categorie;
    }

    public function hydrateId($tableauAssoc): ?VideoCategorie
    {
        $video_categorie = new VideoCategorie($tableauAssoc['id']);
        return $video_categorie;
    }

    public function hydrate($tableauAssoc): ?VideoCategorie
    {
        $video_categorie = new VideoCategorie($tableauAssoc['id'], $tableauAssoc['libelle']);
        return $video_categorie;
    }

    public function hydrateAll(?array $tab): ?array{
        $video_categories = [];
        foreach($tab as $tabAssoc){
            $video_categorie = $this->hydrate($tabAssoc);
            $video_categories[] = $video_categorie;
        }
        return $video_categories;
    }

}