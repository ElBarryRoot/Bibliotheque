<?php
// pour la base de donnees
require_once 'Model.class.php'; 

// pour la classe livre
require_once 'Livre.class.php';

class LivreManager extends Model{

    private $livres;

    public function AjoutLivre ($livre) {
        $this->livres[] = $livre;
    }

    public function getLivres () {
        return $this->livres;
    }
    
    public function  chargementLivres() {
        // affichage
        $req = $this->getBdd()->prepare("SELECT * FROM livres");
        $req->execute();
        $MesLivres = $req->fetchAll(PDO::FETCH_ASSOC);
        $req->closeCursor();

        // parcourir le tableau 
        foreach($MesLivres as $livre){
            $l = new Livre($livre['id'], $livre['titre'], $livre['nbPages'], $livre['image']);
            $this->AjoutLivre($l);
        }
    }
    
    public function getLivreById($id) {
        for($i = 0; $i < count($this->livres); $i++ ){
            if($this->livres[$i]->getId() == $id){
                return $this->livres[$i];
            }
        }
    }
    public function ajoutLivreBD($titre, $nbPages, $image){
        $req = 'INSERT INTO livres(titre, nbPages, image) VALUES (:titre, :nbPages, :image)';
        $tmp = $this->getBdd()->prepare($req);
        $tmp->bindvalue(":titre", $titre, PDO::PARAM_STR);
        $tmp->bindvalue(":nbPages", $nbPages, PDO::PARAM_INT);
        $tmp->bindvalue(":image", $image, PDO::PARAM_STR);
        $resultat = $tmp->execute();
        $tmp->closeCursor();
        if($resultat > 0){
            $livre = new Livre($this->getBdd()->lastInsertId(), $titre, $nbPages, $image);
            $this->AjoutLivre($livre);
        }
    }
    public function supprimerLivreBD($id){
        $pdo = $this->getBdd();
        $tmp = $pdo->prepare("DELETE FROM livres WHERE id = ? ");
        $resultat = $tmp->execute(array($id));
        $tmp->closeCursor();
        if($resultat > 0){
            for($i=0; $i<count($this->livres); $i++){
                $livre = $this->getLivreById($id);
                unset($livre);
            }
        }
    }

    // modification
    public function modificationLivreBD($id, $titre, $nbPages, $image) {
        $pdo = $this->getBdd();
        $tmp = $pdo->prepare("UPDATE livres SET titre = :titre, nbPages = :nbPages, image =  :image WHERE id = :id");
        $tmp->bindvalue(":id", $id, PDO::PARAM_INT);
        $tmp->bindvalue(":titre", $titre, PDO::PARAM_STR);
        $tmp->bindvalue(":nbPages", $nbPages, PDO::PARAM_INT);
        $tmp->bindvalue(":image", $image, PDO::PARAM_STR);
        $resultat = $tmp->execute();
        $tmp->closeCursor();
        if($resultat > 0){
            $this->getLivreById($id)->setTitre($titre);
            $this->getLivreById($id)->setTitre($nbPages);
            $this->getLivreById($id)->setTitre($image);
        }
        
    }


}




?>