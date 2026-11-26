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

    public function upload(Video $video){
        //echo $video->getDuree();
        // $sql = "INSERT INTO ". PREFIXE_TABLE. "video (libelle, description, duree, categorie, cheminVideo, nbVues) VALUES (:libelle, :description, :duree, :categorie, :cheminVideo, :nbVues)";
        // $pdoStatement = $this->pdo->prepare($sql);
        // $pdoStatement->execute([
        //     ':libelle' => $video->getLibelle(),
        //     ':description' => $video->getDescription(),
        //     ':duree' => $video->getDuree(),
        //     ':categorie' => $video->getCategorie(),
        //     ':cheminVideo' => $video->getCheminVideo(),
        //     ':nbVues' => $video->getNbVues()
        // ]);
    }
}