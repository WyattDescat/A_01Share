<?php

class VideoDao {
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

    public function find(int $id): ?Video{// Méthode pour trouver un video par son ID
        $sql = "SELECT * FROM ".PREFIXE_TABLE."video WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $id]);
        $tabAssoc = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($tabAssoc){// Si une video est trouvé, on retourne un objet Video
            return $this->hydrate($tabAssoc);
        } else {
            return null;
        }
    }

    public function findAll(){
        $sql = "SELECT * FROM ".PREFIXE_TABLE."video";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $video = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        return $video;
    }

    public function hydrate(?array $tabAssoc){
        $video = new Video($tabAssoc['id'],$tabAssoc['libelle'], $tabAssoc['description'], $tabAssoc['duree'],$tabAssoc['cheminVideo'],$tabAssoc['nbVues'],$tabAssoc['idCategorie']);
        return $video;
    }

    public function hydrateAll(?array $tab): ?array{
        $videos = [];
        foreach($tab as $tabAssoc){
            $video = $this->hydrate($tabAssoc);
            $videos[] = $video;
        }
        return $videos;
    }

    public function ajoutVideo(Video $video){
        $sql = "INSERT INTO ". PREFIXE_TABLE ."video (id, libelle, description, duree, cheminVideo, nbVues, idAuteur, idCategorie) VALUES (:id, :libelle, :description, :duree, :cheminVideo, :nbVues, :idAuteur, :idCategorie)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ":id" =>$video->getId(),
            ":libelle" => $video->getLibelle(),
            ":description" => $video->getDescription(),
            ":duree" => $video->getDuree(),
            ":cheminVideo" => $video->getCheminVideo(),
            ":nbVues" => $video->getNbVues(),
            ":idAuteur" => 1,
            ":idCategorie" => $video->getCategorie()
        ]);
    }

    public function findIdMax(){
        $sql = "SELECT MAX(id) FROM " . PREFIXE_TABLE . "video";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $result = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        return $result['MAX(id)'];
    }

    public function ajouterVue(int $idVideo){
        $sql = "UPDATE ".PREFIXE_TABLE."video SET nbVues = nbVues + 1 WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $idVideo]);
    }
}