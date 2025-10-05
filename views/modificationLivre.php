<link rel="stylesheet" href="../../assets/css/bootstrap.css">
<?php ob_start() ?>


<form action="<?= URL ?>/livres/mv" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" name="titre" value="<?= $livre->getTitre() ?>" class="form-control"/>
        <label for="nbPage" class="form-label">Nombre de pages</label>
        <input type="number" name="nbPage" value="<?= $livre->getNbPages() ?>" class="form-control mb-2"/>
        <img src="<?= URL ?>/public/images/<?= $livre->getImage() ?>" width="90" alt=""><br>
        <label for="image" class="form-label">Image</label>
        <input type="file" name="image" value="" class="form-control"/>
    </div>
    <input type="hidden" name="id" value="<?= $livre->getId() ?>" class="form-control"/>
    <button class="btn btn-primary" type="submit" name="valider">Validation</button>
</form>



<?php
$content = ob_get_clean();
$titre = "Modification du livre: ".$livre->getId();
require 'template.php';
?>
