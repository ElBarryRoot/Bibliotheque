<?php

use function PHPSTORM_META\type;

require_once 'models/LivreManager.class.php';

class LivresController
{
    private $livresManger;

    public function __construct()
    {
        $this->livresManger = new LivreManager;
        $this->livresManger->chargementLivres();
    }
    // affichage
    public function affichageLivres()
    {
        $livres = $this->livresManger->getLivres();
        require_once 'views/livres.view.php';
    }
    public function afficherLivre($id)
    {
        $livre = $this->livresManger->getLivreById($id);
        require_once 'views/afficherLivre.view.php';
    }
    // ajout
    public function ajoutLivre()
    {
        require 'views/ajoutLivre.php';
    }
    public function ajoutLivreValidation()
    {
        $file = $_FILES['image'];
        $repertoire = "public/images/";
        $monImage = $this->ajoutImage($file, $repertoire);
        $this->livresManger->ajoutLivreBD($_POST["titre"], $_POST["nbPage"], $monImage);
        $_SESSION['alert'] = [
            'type' => 'success',
            'msg' => 'Ajout effectue avec succées'
        ];
        header("Location: " . URL . "livres");
    }

    // supprimer un livre
    public function supprimerLivre($id)
    {
        $monImage = $this->livresManger->getLivreById($id)->getImage();
        var_dump($monImage);
        // pour supprimer l'image dans le dossier
        unlink("public/images/".$monImage);
        // supprimer dans la base
        $this->livresManger->supprimerLivreBD($id);
        $_SESSION['alert'] = [
            'type' => 'success',
            'msg' => 'Suppression effectue avec succées'
        ];
        header("Location: " . URL . "livres");
    }

    // modification du livre
    public function  modificationLivre($id) {
        $livre = $this->livresManger->getLivreById($id);
        require 'views/modificationLivre.php';
    }
    public function modificationValidation () {
        $imageActuelle = $this->livresManger->getLivreById($_POST['id'])->getImage();
        $file = $_FILES['image'];
        if($file['size'] > 0){
            unlink("public/images/".$imageActuelle);
            $repertoire = "public/images/";
            $nouvelleImage = $this->ajoutImage($file, $repertoire);
        }else{
            $nouvelleImage = $imageActuelle;
        }
        $this->livresManger->modificationLivreBD($_POST['id'],$_POST['titre'], $_POST['nbPage'], $nouvelleImage);
        $_SESSION['alert'] = [
            'type' => 'success',
            'msg' => 'modification effectue avec succées'
        ];
        header("Location:". URL . "livres");
    }

    // methode pour ajouter l'image
    private function ajoutImage($file, $dossier)
    {
        if (!(isset($file['name'])) || empty($file['name'])) {
            throw new Exception("Vous devez indiquer une image");
            // echo $errerur = "Vous devez indiquer une image";
        }
        if (!file_exists($dossier))
            mkdir($dossier, 0777);

        // initialise et on cree une valeur aleatoire pour chaque image pour eviter 
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $random = rand(0, 99999);
        $target_file = $dossier . $random . "_" . $file['name'];

        if (!getimagesize($file['tmp_name'])) {
            throw new Exception("Le fichier n'est pas une image");
            // echo $errerur = "Le fichier n'est pas une image";
        }
        if ($extension !== 'jpg' && $extension !== 'png' && $extension !== 'jpeg' && $extension !== 'gif')
            throw new Exception("L'extension du fichier n'est pas reconnu");
        // echo $errerur = "L'extension du fichier n'est pas reconnu";
        if (file_exists($target_file))
            throw new Exception("Le fichier existe deja");
        // echo $errerur = "Le fichier existe deja";
        if (!move_uploaded_file(($file['tmp_name']), $target_file))
            throw new Exception("L'ajout de l'image n'a pas pu fonctionner correctement");
        else return ($random . "_" . $file['name']);
    }
}
